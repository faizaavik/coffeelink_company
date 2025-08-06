<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Kirim email atau simpan ke database
        // Mail::to('info@coffeelink.co.id')->send(new ContactMail($validated));

        return response()->json(['success' => true, 'message' => 'Pesan berhasil dikirim!']);
    }
}