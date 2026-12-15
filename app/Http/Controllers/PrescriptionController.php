<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrescriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Prescription::with(['doctor', 'patient'])->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_resep', 'like', "%{$search}%")
                  ->orWhereHas('patient', fn ($p) => $p->where('nama', 'like', "%{$search}%"))
                  ->orWhereHas('doctor', fn ($d) => $d->where('nama', 'like', "%{$search}%"));
            });
        }

        $prescriptions = $query->paginate(10)->withQueryString();

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $doctors = Doctor::where('is_active', true)->orderBy('nama')->get();
        $patients = Patient::orderBy('nama')->get();
        $nomorResep = Prescription::generateNomorResep();

        return view('prescriptions.create', compact('doctors', 'patients', 'nomorResep'));
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        $patientId = $this->resolvePatientId($request, $data);

        $prescription = DB::transaction(function () use ($data, $patientId, $request) {
            $prescription = Prescription::create([
                'nomor_resep' => Prescription::generateNomorResep(),
                'doctor_id' => $data['doctor_id'],
                'patient_id' => $patientId,
                'user_id' => $request->user()?->id,
                'tanggal_resep' => $data['tanggal_resep'] ?? now()->toDateString(),
                'catatan' => $data['catatan'] ?? null,
            ]);

            foreach ($data['items'] as $i => $item) {
                $prescription->items()->create([
                    'nama_obat' => $item['nama_obat'],
                    'bentuk_sediaan' => $item['bentuk_sediaan'] ?? null,
                    'dosis' => $item['dosis'] ?? null,
                    'jumlah' => $item['jumlah'],
                    'aturan_pakai' => $item['aturan_pakai'],
                    'urutan' => $i + 1,
                ]);
            }

            return $prescription;
        });

        return redirect()
            ->route('prescriptions.show', $prescription)
            ->with('success', 'Resep berhasil dibuat.');
    }

    public function show(Prescription $prescription)
    {
        $prescription->load(['doctor', 'patient', 'items']);

        return view('prescriptions.show', compact('prescription'));
    }

    public function edit(Prescription $prescription)
    {
        $prescription->load('items');
        $doctors = Doctor::where('is_active', true)->orderBy('nama')->get();
        $patients = Patient::orderBy('nama')->get();

        return view('prescriptions.edit', compact('prescription', 'doctors', 'patients'));
    }

    public function update(Request $request, Prescription $prescription)
    {
        $data = $this->validateData($request);
        $patientId = $this->resolvePatientId($request, $data);

        DB::transaction(function () use ($prescription, $data, $patientId) {
            $prescription->update([
                'doctor_id' => $data['doctor_id'],
                'patient_id' => $patientId,
                'tanggal_resep' => $data['tanggal_resep'] ?? $prescription->tanggal_resep,
                'catatan' => $data['catatan'] ?? null,
            ]);

            $prescription->items()->delete();
            foreach ($data['items'] as $i => $item) {
                $prescription->items()->create([
                    'nama_obat' => $item['nama_obat'],
                    'bentuk_sediaan' => $item['bentuk_sediaan'] ?? null,
                    'dosis' => $item['dosis'] ?? null,
                    'jumlah' => $item['jumlah'],
                    'aturan_pakai' => $item['aturan_pakai'],
                    'urutan' => $i + 1,
                ]);
            }
        });

        return redirect()
            ->route('prescriptions.show', $prescription)
            ->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy(Prescription $prescription)
    {
        $prescription->delete();

        return redirect()->route('prescriptions.index')->with('success', 'Resep dihapus.');
    }

    public function print(Prescription $prescription)
    {
        $prescription->load(['doctor', 'patient', 'items']);

        return view('prescriptions.print', compact('prescription'));
    }

    public function pdf(Prescription $prescription)
    {
        $prescription->load(['doctor', 'patient', 'items']);

        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription'))
            ->setPaper('a5', 'portrait');

        return $pdf->download('Resep-' . $prescription->nomor_resep . '.pdf');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'patient_id' => ['nullable', 'exists:patients,id'],
            'patient_nama' => ['required_without:patient_id', 'nullable', 'string', 'max:150'],
            'patient_umur' => ['nullable', 'integer', 'min:0', 'max:150'],
            'patient_jenis_kelamin' => ['required_without:patient_id', 'nullable', 'in:Laki-laki,Perempuan'],
            'patient_alamat' => ['nullable', 'string'],
            'patient_telepon' => ['nullable', 'string', 'max:50'],
            'tanggal_resep' => ['nullable', 'date'],
            'catatan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.nama_obat' => ['required', 'string', 'max:150'],
            'items.*.bentuk_sediaan' => ['nullable', 'string', 'max:100'],
            'items.*.dosis' => ['nullable', 'string', 'max:100'],
            'items.*.jumlah' => ['required', 'string', 'max:100'],
            'items.*.aturan_pakai' => ['required', 'string', 'max:255'],
        ]);
    }

    private function resolvePatientId(Request $request, array $data): int
    {
        if (! empty($data['patient_id'])) {
            return (int) $data['patient_id'];
        }

        $patient = Patient::create([
            'nama' => $data['patient_nama'],
            'umur' => $data['patient_umur'] ?? null,
            'jenis_kelamin' => $data['patient_jenis_kelamin'],
            'alamat' => $data['patient_alamat'] ?? null,
            'nomor_telepon' => $data['patient_telepon'] ?? null,
        ]);

        return $patient->id;
    }
}
