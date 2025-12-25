<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Models\Pesan;


class PesanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|max:100',
            'email' => 'nullable|email',
            'isi_pesan' => 'required',
        ]);

        Pesan::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'isi_pesan' => $request->isi_pesan,
            'is_published' => false,
        ]);

        return back()->with('success', 'Pesan kamu berhasil dikirim 🙌');
    }
}