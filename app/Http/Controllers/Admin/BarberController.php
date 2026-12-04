<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barber;
use Illuminate\Http\Request;

class BarberController extends Controller
{
    // Menampilkan daftar barber
    public function index(Request $request)
    {
        $search = $request->input('search');

        $barbers = Barber::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.barbers.index', compact('barbers', 'search'));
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

    // Menghapus barber
    public function destroy(Barber $barber)
    {
        $barber->delete();

        return redirect()
            ->route('admin.barbers.index')
            ->with('success', 'Barber berhasil dihapus!');
    }

    // Mengubah status aktif/nonaktif barber
    public function toggleStatus(Barber $barber)
    {
        $barber->update([
            'status' => $barber->status === 'aktif'
                ? 'tidak_aktif'
                : 'aktif',
        ]);

        return redirect()
            ->route('admin.barbers.index')
            ->with('success', 'Status barber berhasil diperbarui!');
    }
}
