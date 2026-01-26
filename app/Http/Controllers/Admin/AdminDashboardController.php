<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request): View
    {
        // Simplemente devuelve la vista del dashboard de administración.
        // La vista 'dashboard' ya existe en resources/views/dashboard.blade.php
        return view('dashboard');
    }
}
