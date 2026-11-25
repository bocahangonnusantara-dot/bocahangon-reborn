<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;   
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    
public function index()
{
    $totalKaryawan = Employee::count();

    $karyawanAktif = Employee::where('status', 'Aktif')
        ->count();

    $karyawanTidakAktif = Employee::where('status', 'Tidak Aktif')
        ->count();

    $karyawan = Employee::with('regency')
        ->latest()
        ->paginate(10);

    return view('input-data.karyawan.index', compact(
        'totalKaryawan',
        'karyawanAktif',
        'karyawanTidakAktif',
        'karyawan'
    ));
}


    public function create()
    {
        return view('input-data.karyawan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'kewarganegaraan' => ['required', Rule::in(['WNI', 'WNA'])],
            'pekerjaan' => ['nullable', 'string', 'max:255'],

            'nik' => [
                'nullable', 'digits:16',
                Rule::unique('employees', 'nik'),
            ],
            'npwp' => ['nullable', 'regex:/^[0-9]{15,16}$/'],

            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'regency_id' => ['nullable', 'integer', 'exists:regencies,id'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
            'village_id' => ['nullable', 'integer', 'exists:villages,id'],

            'jalan' => ['nullable', 'string'],
            'rt' => ['nullable', 'string', 'max:3'],
            'rw' => ['nullable', 'string', 'max:3'],
            'kode_pos' => ['nullable', 'digits:5'],

            'no_hp' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:255'],

            'jabatan' => ['nullable', 'string', 'max:255'],
            'tanggal_masuk' => ['nullable', 'date'],
            'tanggal_keluar' => [
                'nullable', 'date', 'after_or_equal:tanggal_masuk',
            ],
            'status' => [
                'required', Rule::in(['Aktif', 'Tidak Aktif']),
            ],
            'keterangan' => ['nullable', 'string'],

            'foto' => ['nullable', 'image', 'max:2048'],
            'file_cv' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_ktp' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_npwp' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        foreach (['foto', 'file_cv', 'file_ktp', 'file_npwp'] as $field) {
            if ($request->hasFile($field)) {
                $validated[$field] = $request->file($field)
                    ->store('employees/' . $field, 'local');
            }
        }

        Employee::create($validated);

        return redirect()
            ->route('input-data.karyawan')
            ->with('success', 'Data karyawan berhasil disimpan.');
    }
    public function show(Employee $employee)
{
    $employee->load([
        'province',
        'regency',
        'district',
        'village',
    ]);

    return view(
        'input-data.karyawan.show',
        compact('employee')
    );
}

public function edit(Employee $employee)
{
    $employee->load([
        'province',
        'regency',
        'district',
        'village',
    ]);

    return view(
        'input-data.karyawan.edit',
        compact('employee')
    );
}

public function update(Request $request, Employee $employee)
{
    $validated = $request->validate([
        'nama' => ['required', 'string', 'max:255'],
        'tempat_lahir' => ['nullable', 'string', 'max:255'],
        'tanggal_lahir' => ['nullable', 'date'],
        'kewarganegaraan' => [
            'required', Rule::in(['WNI', 'WNA'])
        ],
        'pekerjaan' => ['nullable', 'string', 'max:255'],

        'nik' => [
            'nullable',
            'digits:16',
            Rule::unique('employees', 'nik')->ignore($employee->id),
        ],
        'npwp' => ['nullable', 'regex:/^[0-9]{15,16}$/'],

        'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
        'regency_id' => ['nullable', 'integer', 'exists:regencies,id'],
        'district_id' => ['nullable', 'integer', 'exists:districts,id'],
        'village_id' => ['nullable', 'integer', 'exists:villages,id'],

        'jalan' => ['nullable', 'string'],
        'rt' => ['nullable', 'string', 'max:3'],
        'rw' => ['nullable', 'string', 'max:3'],
        'kode_pos' => ['nullable', 'digits:5'],

        'no_hp' => ['nullable', 'string', 'max:25'],
        'email' => ['nullable', 'email', 'max:255'],

        'jabatan' => ['nullable', 'string', 'max:255'],
        'tanggal_masuk' => ['nullable', 'date'],
        'tanggal_keluar' => [
            'nullable', 'date', 'after_or_equal:tanggal_masuk'
        ],
        'status' => [
            'required', Rule::in(['Aktif', 'Tidak Aktif'])
        ],
        'keterangan' => ['nullable', 'string'],

        'foto' => ['nullable', 'image', 'max:2048'],
        'file_cv' => [
            'nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'
        ],
        'file_ktp' => [
            'nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'
        ],
        'file_npwp' => [
            'nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'
        ],
    ]);

    foreach (['foto', 'file_cv', 'file_ktp', 'file_npwp'] as $field) {
        if ($request->hasFile($field)) {
            $validated[$field] = $request->file($field)
                ->store('employees/' . $field, 'local');
        }
    }

    $employee->update($validated);

    return redirect()
        ->route('input-data.karyawan.show', $employee)
        ->with('success', 'Perubahan data karyawan berhasil disimpan.');
}

public function print(Employee $employee)
{
    $employee->load([
        'province',
        'regency',
        'district',
        'village',
    ]);

    return view(
        'input-data.karyawan.print',
        compact('employee')
    );
}

public function photo(Employee $employee)
{
    abort_unless(
        $employee->foto &&
        Storage::disk('local')->exists($employee->foto),
        404
    );

    return Storage::disk('local')->response(
        $employee->foto,
        null,
        ['Content-Disposition' => 'inline']
    );
}
public function destroy(Employee $employee)
{
    $nama = $employee->nama;

    $employee->delete();

    return redirect()
        ->route('input-data.karyawan')
        ->with(
            'success',
            "Data karyawan {$nama} berhasil dihapus."
        );
}
}
