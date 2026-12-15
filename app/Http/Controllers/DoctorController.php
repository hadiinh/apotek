<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::latest()->paginate(10);

        return view('doctors.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('tanda_tangan')) {
            $data['tanda_tangan'] = $request->file('tanda_tangan')->store('signatures', 'public');
        }

        Doctor::create($data);

        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil disimpan.');
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('tanda_tangan')) {
            if ($doctor->tanda_tangan) {
                Storage::disk('public')->delete($doctor->tanda_tangan);
            }
            $data['tanda_tangan'] = $request->file('tanda_tangan')->store('signatures', 'public');
        }

        $doctor->update($data);

        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->tanda_tangan) {
            Storage::disk('public')->delete($doctor->tanda_tangan);
        }

        $doctor->delete();

        return redirect()->route('doctors.index')->with('success', 'Data dokter dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'sip' => ['required', 'string', 'max:100'],
            'alamat_praktik' => ['required', 'string'],
            'nomor_telepon' => ['nullable', 'string', 'max:50'],
            'tanda_tangan' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
