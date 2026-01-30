<?php

namespace App\Http\Controllers;

use App\Models\avancement;
use App\Models\proposition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class freelancerController extends Controller
{
     public function dashboard()
{
    $freelancerId = Auth::id();
    return view('freelancer.dashboard', [
        'totalPropositions' => proposition::where('freelancer_id', $freelancerId)->count(),
        'totalAvancements'  => avancement::where('freelancer_id', $freelancerId)->count(),
    ]);
}
}
