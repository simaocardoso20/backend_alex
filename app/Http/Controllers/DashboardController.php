<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
       // Função para a página inicial do Dashboard

    public function dashboard(){
        return view('dashboard.dashboard');
    }

}

