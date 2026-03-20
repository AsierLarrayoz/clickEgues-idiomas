<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Esta vista usará el layout de Metronic que me pasaste
        return view('dashboard');
    }
}
