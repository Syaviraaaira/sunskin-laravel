<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\SkinProblem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ConsultationController extends Controller
{
    public function index()
    {
        $skinProblems = SkinProblem::all();
        // Static arrays for form, could also be driven by DB
        $skinTypes = ['Oily', 'Dry', 'Combination', 'Sensitive', 'Normal'];
        $categories = ['Serum', 'Toner', 'Moisturizer', 'Cleanser', 'Sunscreen'];

        return view('user.consultation.index', compact('skinProblems', 'skinTypes', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'skin_type' => 'required|string',
            'skin_problem' => 'required|string',
            'category' => 'required|string',
        ]);

        // Placeholder logic to call FastAPI
        // In reality, this would be the URL to the FastAPI service
        $fastApiUrl = env('FASTAPI_URL', 'http://localhost:8000/api/recommend');

        try {
            $response = Http::timeout(10)->post($fastApiUrl, [
                'skin_type' => $validated['skin_type'],
                'problem' => $validated['skin_problem'],
                'category' => $validated['category']
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $recommendationResult = $data['recommendation'] ?? 'No specific recommendation found.';
                $recommendationDescription = $data['description'] ?? '';
            } else {
                $recommendationResult = 'Error communicating with AI service.';
                $recommendationDescription = 'Please try again later.';
            }
        } catch (\Exception $e) {
            Log::error('FastAPI Connection Error: ' . $e->getMessage());
            $recommendationResult = 'AI Service Unavailable.';
            $recommendationDescription = 'We could not reach the recommendation engine. Using fallback logic or please try again later.';
        }

        // Save Consultation
        $consultation = Consultation::create([
            'user_id' => auth()->id(),
            'skin_type' => $validated['skin_type'],
            'skin_problem' => $validated['skin_problem'],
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
