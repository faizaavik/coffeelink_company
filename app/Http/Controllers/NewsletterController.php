<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255|unique:newsletters,email',
        ]);

        // Simpan email ke database atau kirim ke layanan newsletter
        // Contoh: Newsletter::create(['email' => $validated['email']]);

        return response()->json(['success' => true, 'message' => 'Berhasil berlangganan newsletter!']);
    }
}
