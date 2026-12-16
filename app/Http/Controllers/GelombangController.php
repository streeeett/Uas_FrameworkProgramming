<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\Gelombang;

class GelombangController extends Controller
{
    public function index(): View
    {
        $gelombangs = Gelombang::withCount('pendaftaran')
            ->orderByDesc('tanggal_tutup')
            ->get();

        return view('gelombang.index', compact('gelombangs'));
    }

    public function create(): View
    {
        return view('gelombang.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'kuota' => 'required|integer|min:1',
            'tanggal_tutup' => 'required|date',
        ]);

        Gelombang::create($validatedData);

        return redirect()->route('gelombang.index')->with('success', 'Gelombang berhasil ditambahkan.');
    }
}
