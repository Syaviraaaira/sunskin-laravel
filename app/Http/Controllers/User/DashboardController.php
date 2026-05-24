<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $consultations = $user->consultations()->with('histories')->latest()->take(5)->get();
        $totalConsultations = $user->consultations()->count();

        return view('user.dashboard', compact('consultations', 'totalConsultations'));
    }
}
