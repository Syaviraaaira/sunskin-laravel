<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SkinProblem;
use App\Models\NotableEffect;
use Illuminate\Support\Facades\DB;

class ConsultationDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Wipe existing data
        SkinProblem::truncate();
        NotableEffect::truncate();

        // Exact problems from Streamlit app.py line 125
        $problems = [
            'Kulit Kusam', 'Jerawat', 'Bekas Jerawat', 'Pori-pori Besar', 
            'Flek Hitam', 'Garis Halus dan Kerutan', 'Komedo', 
            'Warna Kulit Tidak Merata', 'Kemerahan', 'Kulit Kendur'
        ];

        foreach ($problems as $p) {
            SkinProblem::create([
                'problem_name' => $p,
                'description' => 'Masalah kulit: ' . $p
            ]);
        }

        // Notable effects commonly found in export_skincare.csv
        $effects = [
            'Acne-Free', 'Pore-Care', 'Brightening', 'Anti-Aging', 
            'Soothing', 'Balancing', 'Moisturizing', 'Hydrating', 
            'Black-Spot', 'Skin-Barrier', 'Oil-Control', 'UV-Protection',
            'Refreshing', 'No-Whitecast'
        ];

        foreach ($effects as $e) {
            NotableEffect::create([
                'effect_name' => $e,
                'description' => 'Memberikan manfaat: ' . $e
            ]);
        }
    }
}
