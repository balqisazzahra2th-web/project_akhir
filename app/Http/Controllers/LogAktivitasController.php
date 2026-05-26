<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index()
    {
        $logs = \App\Models\LogAktivitas::with('user')->orderBy('created_at', 'desc')->get();
        return view('pages.log', compact('logs'));
    }
}
