<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\SkinProblem;
use App\Models\NotableEffect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;

class ConsultationController extends Controller
{
    public function index()
    {
        $skinProblems = SkinProblem::all();
        $notableEffects = NotableEffect::all();
        // Static arrays for form, could also be driven by DB
        $skinTypes = ['Oily', 'Dry', 'Combination', 'Sensitive', 'Normal'];
        $categories = ['Serum', 'Toner', 'Moisturizer', 'Cleanser', 'Sunscreen', 'Face Wash'];

        return view('user.consultation.index', compact('skinProblems', 'notableEffects', 'skinTypes', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'skin_type' => 'required|string',
            'skin_problem' => 'required|string',
            'category' => 'required|string',
        ]);

        try {
            $pythonScriptPath = base_path('ml-api/recommend.py');
            // For python script, it expects 'problems' (list) and 'notable_effects' (list)
            $inputData = json_encode([
                'skin_type' => $validated['skin_type'],
                'problems' => [$validated['skin_problem']],
                'notable_effects' => [],
                'product_type' => $validated['category']
            ]);

            $pythonExecutable = env('PYTHON_PATH', 'python');
            $process = new Process(
                [$pythonExecutable, $pythonScriptPath, $inputData],
                null,
                array_merge($_SERVER, $_ENV, getenv(), [
                    'SystemRoot' => getenv('SystemRoot') ?: 'C:\Windows',
                    'PATH' => getenv('PATH')
                ])
            );
            $process->setTimeout(60);
            $process->run();

            if (!$process->isSuccessful()) {
                throw new \Exception($process->getErrorOutput());
            }

            $output = $process->getOutput();
            $data = json_decode($output, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                 throw new \Exception("Failed to decode JSON from Python script. Output: " . $output);
            }

            if (isset($data['error'])) {
                 throw new \Exception("Python script error: " . $data['error']);
            }

            if (!empty($data['recommendations']) && count($data['recommendations']) > 0) {
                $topProduct = $data['recommendations'][0];
                $recommendationResult = $topProduct['product_name'] . ' (' . $topProduct['brand'] . ')';
                $details = [
                    'description' => $topProduct['description'],
                    'price' => $topProduct['price'],
                    'picture_src' => $topProduct['picture_src'],
                    'notable_effects' => $topProduct['notable_effects']
                ];
                $recommendationDescription = json_encode($details);
            } else {
                $recommendationResult = 'Tidak ada rekomendasi spesifik yang ditemukan.';
                $recommendationDescription = json_encode(['description' => 'Kami tidak dapat menemukan produk yang persis sesuai dengan kriteria Anda.']);
            }
        } catch (\Exception $e) {
            Log::error('ML Integration Error: ' . $e->getMessage());
            $recommendationResult = 'Layanan Rekomendasi Tidak Tersedia.';
            $recommendationDescription = json_encode(['description' => 'Kami tidak dapat membuat rekomendasi saat ini. Silakan coba lagi nanti.']);
        }

        // Save Consultation
        $consultation = Consultation::create([
            'user_id' => auth()->id(),
            'skin_type' => $validated['skin_type'],
            'skin_problem' => $validated['skin_problem'],
            'notable_effects' => '',
            'category' => $validated['category'],
            'recommendation_result' => $recommendationResult,
            'recommendation_description' => $recommendationDescription,
        ]);

        // Save History
        $consultation->histories()->create([
            'user_id' => auth()->id(),
            'result' => $recommendationResult,
        ]);

        return view('user.consultation.result', compact('consultation'));
    }
}
