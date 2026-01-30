<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        if(Auth::user()->role=="admin"){
            return view('admin.dashboard');
        }elseif(Auth::user()->role=="client"){
            return view('client.dashboard');
        }elseif(Auth::user()->role="freelancer"){
         return view('freelancer.dashboard');
        }else{
            abort(403);
        }
        // return view('home');
    }

    // pour affichage de notification en temps reel
    // Dans votre contrôleur (par exemple HomeController)


}
