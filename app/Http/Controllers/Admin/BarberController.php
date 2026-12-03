<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    // Menampilkan daftar barber
    public function index()
    {
        $barbers = Barber::latest()->paginate(10);

        return view('admin.barbers.index', compact('barbers'));
    }

    // Menampilkan form tambah barber
    public function create()
    {
        return view('admin.barbers.create');
    }

    // Menyimpan barber baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        Barber::create($validated);

        return redirect()
            ->route('admin.barbers.index')
            ->with('success', 'Barber berhasil ditambahkan!');
    }

    // Menampilkan form edit barber
    public function edit(Barber $barber)
    {
        return view('admin.barbers.edit', compact('barber'));
    }

    // Memperbarui data barber
    public function update(Request $request, Barber $barber)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $barber->update($validated);

        return redirect()
            ->route('admin.barbers.index')
            ->with('success', 'Data barber berhasil diperbarui!');
    }

}
