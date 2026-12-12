<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PortfolioController extends Controller
{
    public function index()
    {
        $data = config('portfolio');

        return view('portfolio', ['data' => $data, 'profile' => $data['profile']]);
    }

    public function cv()
    {
        $data = config('portfolio');

        return view('cv', ['data' => $data, 'profile' => $data['profile']]);
    }

    public function camera()
    {
        $data = config('portfolio');

        return view('camera', ['data' => $data, 'profile' => $data['profile']]);
    }

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'message' => 'required|string',
        ]);

        // Sementara: catat di log Laravel (atau kirim email)
        \Log::info('New contact form submission', $validated);

        return back()->with('status', 'Pesan berhasil terkirim! Saya akan membalas segera.');
    }
}
