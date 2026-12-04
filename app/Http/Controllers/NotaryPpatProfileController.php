<?php

namespace App\Http\Controllers;

use App\Models\NotaryPpatProfile;
use App\Models\NotaryPpatCertificate;
use App\Models\NotaryPpatEducation;
use App\Models\NotaryPpatWorkExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\NotaryPpatBankPartner;

class NotaryPpatProfileController extends Controller
{
    private function tenantId(): int
    {
        return app(\App\Services\Tenancy\NotaryProfileTenant::class)->resolve();
    }

    private function tenantProfile(): \Illuminate\Database\Eloquent\Builder
    {
        $id = $this->tenantId();
        $query = NotaryPpatProfile::where('tenant_id', $id);
        abort_if((clone $query)->count() > 1, 409, 'Ambiguous office profile.');
        return $query;
    }

    private function createTenantChild($relation, array $data)
    {
        $child = $relation->make($data);
        $child->tenant_id = $this->tenantId();
        $child->save();
        return $child;
    }

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN DATA NOTARIS & PPAT
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $profile = $this->tenantProfile()->first();

        return view('input-data.notaris-ppat', [
            'profile' => $profile,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN DATA PER BAGIAN
    |--------------------------------------------------------------------------
    */

    public function storeSection(Request $request)
    {
        $userId = auth()->id();

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $bagian = (string) $request->input('bagian', '');

        /*
        |--------------------------------------------------------------
        | VALIDASI SETIAP BAGIAN
        |--------------------------------------------------------------
        */

        $rules = [

            // 1. IDENTITAS PRIBADI
            '0' => [
                'nama_lengkap' => 'required|string|max:255',
                'gelar_depan' => 'nullable|string|max:255',
                'gelar_belakang' => 'nullable|string|max:255',
                'tempat_lahir' => 'nullable|string|max:255',
                'tanggal_lahir' => 'nullable|date',
                'nik' => 'nullable|digits:16',
                'npwp' => 'nullable|string|max:255',
                'nomor_telepon' => 'nullable|string|max:255',
                'email' => 'nullable|email|max:255',
            ],

            // 2. ALAMAT RUMAH
            '1' => [
                'rumah_province_id' => 'nullable|string',
                'rumah_regency_id' => 'nullable|string',
                'rumah_district_id' => 'nullable|string',
                'rumah_village_id' => 'nullable|string',
                'alamat_rumah' => 'nullable|string',
                'rumah_rt' => 'nullable|string|max:3',
                'rumah_rw' => 'nullable|string|max:3',
                'rumah_kode_pos' => 'nullable|string|max:10',
            ],

            // 3. ALAMAT KANTOR
            '2' => [
                'kantor_province_id' => 'nullable|string',
                'kantor_regency_id' => 'nullable|string',
                'kantor_district_id' => 'nullable|string',
                'kantor_village_id' => 'nullable|string',
                'alamat_kantor' => 'nullable|string',
                'kantor_rt' => 'nullable|string|max:3',
                'kantor_rw' => 'nullable|string|max:3',
                'kantor_kode_pos' => 'nullable|string|max:10',
                'telepon_kantor' => 'nullable|string|max:255',
                'email_kantor' => 'nullable|email|max:255',
            ],

            // 4. SK PENGANGKATAN NOTARIS
            '3' => [
                'notaris_nomor_sk' => 'nullable|string|max:255',
                'notaris_tanggal_sk' => 'nullable|date',
                'notaris_penerbit_sk' => 'nullable|string|max:255',

                'notaris_province_id' => [
                    'nullable',
                    'string',
                    Rule::exists('provinces', 'id'),
                ],

                'notaris_regency_id' => [
                    'nullable',
                    'string',
                    Rule::exists('regencies', 'id')
                        ->where(
                            'province_id',
                            $request->input('notaris_province_id')
                        ),
                ],

                'notaris_file_sk' => [
                    'nullable',
                    'file',
                    'mimes:pdf,jpg,jpeg,png',
                    'max:5120',
                ],
            ],

            // 5. BERITA ACARA SUMPAH NOTARIS
            '4' => [
                'notaris_nomor_ba_sumpah' =>
                    'nullable|string|max:255',

                'notaris_tanggal_sumpah' =>
                    'nullable|date',

                'notaris_pejabat_sumpah' =>
                    'nullable|string|max:255',

                'notaris_tempat_sumpah' =>
                    'nullable|string|max:255',

                'notaris_file_ba_sumpah' => [
                    'nullable',
                    'file',
                    'mimes:pdf,jpg,jpeg,png',
                    'max:5120',
                ],
            ],


'5' => [
    'notaris_mulai_jabatan' => 'nullable|date',
    'notaris_akhir_jabatan' => 'nullable|date|after_or_equal:notaris_mulai_jabatan',
    'notaris_status_jabatan' => [
        'nullable',
        Rule::in([
            'aktif',
            'cuti',
            'diberhentikan_sementara',
            'berhenti',
        ]),
    ],
    'notaris_ada_perpanjangan' => [
        'required',
        Rule::in(['ada', 'tidak']),
    ],
    'notaris_nomor_sk_perpanjangan' => 'nullable|string|max:255',
    'notaris_tanggal_sk_perpanjangan' => 'nullable|date',
    'notaris_penerbit_sk_perpanjangan' => 'nullable|string|max:255',
    'notaris_akhir_perpanjangan' => 'nullable|date',
    'notaris_file_sk_perpanjangan' => [
        'nullable',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],
],


// 7. SK NOTARIS PEMBUAT AKTA KOPERASI (NPAK)
'6' => [
    'notaris_memiliki_npak' => [
        'required',
        Rule::in(['ada', 'tidak']),
    ],
    'notaris_npak_nomor_sk' => 'nullable|string|max:255',
    'notaris_npak_tanggal_sk' => 'nullable|date',
    'notaris_npak_penerbit_sk' => 'nullable|string|max:255',
    'notaris_npak_status' => [
        'nullable',
        Rule::in(['aktif', 'tidak_aktif']),
    ],
    'notaris_npak_file_sk' => [
        'nullable',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],
],

// 8. SK PENGANGKATAN PPAT
'7' => [
    'ppat_status_pengangkatan' => [
        'required',
        Rule::in(['belum', 'sudah']),
    ],
    'ppat_nomor_sk' => 'nullable|string|max:255',
    'ppat_tanggal_sk' => 'nullable|date',
    'ppat_penerbit_sk' => 'nullable|string|max:255',
    'ppat_province_id' => [
        'nullable',
        'string',
        Rule::exists('provinces', 'id'),
    ],
    'ppat_regency_id' => [
        'nullable',
        'string',
        Rule::exists('regencies', 'id')
            ->where(
                'province_id',
                $request->input('ppat_province_id')
            ),
    ],
    'ppat_mulai_jabatan' => 'nullable|date',
    'ppat_file_sk' => [
        'nullable',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],
],

'8' => [
    'ppat_status_sumpah' => [
        'required',
        Rule::in(['belum', 'sudah']),
    ],

    'ppat_nomor_ba_sumpah' =>
        'nullable|string|max:255',

    'ppat_tanggal_sumpah' =>
        'nullable|date',

    'ppat_pejabat_sumpah' =>
        'nullable|string|max:255',

    'ppat_tempat_sumpah' =>
        'nullable|string|max:255',

    'ppat_file_ba_sumpah' => [
        'nullable',
        'file',
        'mimes:pdf,jpg,jpeg,png',
        'max:5120',
    ],
],

];

        /*
        |--------------------------------------------------------------
        | PERIKSA BAGIAN
        |--------------------------------------------------------------
        */

        if (!array_key_exists($bagian, $rules)) {
            return response()->json([
                'success' => false,
                'message' => 'Bagian formulir tidak valid.',
            ], 422);
        }

        $data = $request->validate($rules[$bagian]);

        /*
        |--------------------------------------------------------------
        | AMBIL PROFIL PENGGUNA
        |--------------------------------------------------------------
        */

        $profile = $this->tenantProfile()->first();

        if (!$profile && $bagian !== '0') {
            return response()->json([
                'success' => false,
                'message' =>
                    'Simpan Identitas Pribadi terlebih dahulu.',
            ], 422);
        }

        if (!$profile) {
            abort(409, 'Office profile must be provisioned during onboarding.');
        }

        
/*
|--------------------------------------------------------------------------
| KONFIGURASI UPLOAD DOKUMEN
|--------------------------------------------------------------------------
*/

$oldFile = null;
$newFile = null;

$fileConfigs = [
    '3' => [
        'field' => 'notaris_file_sk',
        'folder' => 'sk-notaris',
    ],
    '4' => [
        'field' => 'notaris_file_ba_sumpah',
        'folder' => 'ba-sumpah-notaris',
    ],
    '5' => [
        'field' => 'notaris_file_sk_perpanjangan',
        'folder' => 'sk-perpanjangan-notaris',
    ],
    '6' => [
        'field' => 'notaris_npak_file_sk',
        'folder' => 'sk-npak',
    ],
    '7' => [
        'field' => 'ppat_file_sk',
        'folder' => 'sk-ppat',
    ],
    '8' => [
        'field' => 'ppat_file_ba_sumpah',
        'folder' => 'ba-sumpah-ppat',
    ],
];

/*
|--------------------------------------------------------------------------
| PROSES UPLOAD
|--------------------------------------------------------------------------
*/

if (isset($fileConfigs[$bagian])) {

    $config = $fileConfigs[$bagian];
    $fileField = $config['field'];

    unset($data[$fileField]);

    $bolehUpload = true;

    if (
        $bagian === '5' &&
        ($data['notaris_ada_perpanjangan'] ?? null) === 'tidak'
    ) {
        $bolehUpload = false;
    }

    if (
        $bagian === '6' &&
        ($data['notaris_memiliki_npak'] ?? null) === 'tidak'
    ) {
        $bolehUpload = false;
    }

    if ($bolehUpload && $request->hasFile($fileField)) {

        $oldFile = $profile->{$fileField};

        $newFile = $request->file($fileField)->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/' . $config['folder'],
            'local'
        );

        if ($newFile === false) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengunggah dokumen.',
            ], 500);
        }

        $data[$fileField] = $newFile;
    }
}

/*
|--------------------------------------------------------------------------
| BAGIAN 6 - PERPANJANGAN MASA JABATAN
|--------------------------------------------------------------------------
*/

if (
    $bagian === '5' &&
    ($data['notaris_ada_perpanjangan'] ?? null) === 'tidak'
) {
    foreach ([
        'notaris_nomor_sk_perpanjangan',
        'notaris_tanggal_sk_perpanjangan',
        'notaris_penerbit_sk_perpanjangan',
        'notaris_akhir_perpanjangan',
    ] as $field) {
        $data[$field] = null;
    }

    // Arsip SK perpanjangan yang sudah diunggah tetap disimpan.
    // Penghapusan dokumen dilakukan melalui alur arsip tersendiri.
}

/*
|--------------------------------------------------------------------------
| BAGIAN 7 - SK NPAK
|--------------------------------------------------------------------------
*/

if (
    $bagian === '6' &&
    ($data['notaris_memiliki_npak'] ?? null) === 'tidak'
) {
    // Pertahankan arsip SK lama.
    // Hanya ubah status kepemilikan NPAK.
    $data = [
        'notaris_memiliki_npak' => 'tidak',
    ];
}

/*
|--------------------------------------------------------------------------
| SIMPAN DATA KE DATABASE
|--------------------------------------------------------------------------
*/

try {

    $profile->fill($data);
    $profile->save();

} catch (\Throwable $e) {

    if ($newFile) {
        Storage::disk('local')->delete($newFile);
    }

    throw $e;
}

/*
|--------------------------------------------------------------------------
| HAPUS FILE LAMA SETELAH BERHASIL DISIMPAN
|--------------------------------------------------------------------------
*/

if (
    $oldFile &&
    $oldFile !== $newFile
) {
    Storage::disk('local')->delete($oldFile);
}


        /*
        |--------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'message' => 'Bagian berhasil disimpan.',
        ]);
    }



public function certificates()
{
    $profile = $this->tenantProfile()->firstOrFail();

    $certificates = $profile->certificates()
        ->where('tenant_id', $profile->tenant_id)
        ->orderByDesc('tanggal_kegiatan')
        ->get();

    // Mengambil nama Kabupaten/Kota dari master wilayah
    $regencies = \Illuminate\Support\Facades\DB::table('regencies')
        ->pluck('name', 'id');

    $certificates->transform(function ($certificate) use ($regencies) {

        $certificate->regency_name =
            $regencies->get($certificate->regency_id)
            ?? 'Wilayah tidak ditemukan';

        return $certificate;
    });

    return response()->json([
        'success' => true,
        'data' => $certificates,
    ]);
}



public function storeCertificate(Request $request)
{
    $profile = $this->tenantProfile()->firstOrFail();

   $data = $request->validate([
    'nama_kegiatan' => 'required|string|max:255',
    'tanggal_kegiatan' => 'required|date',
    'penyelenggara' => 'nullable|string|max:255',
    'lokasi' => 'nullable|string|max:255',
    'province_id' => 'nullable|exists:provinces,id',
    'regency_id' => [
        'nullable',
        Rule::exists('regencies', 'id')
            ->where(
                'province_id',
                $request->input('province_id')
            ),
    ],
    'jenis_kegiatan' => 'nullable|string|max:255',
    'poin_notaris' => 'required|numeric|min:0',
    'poin_ppat' => 'required|numeric|min:0',
    'file_sertifikat' =>
        'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
]);

    $file = $request->file('file_sertifikat');

    unset($data['file_sertifikat']);

    $path = null;

    if ($file) {
        $path = $file->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/sertifikat',
            'local'
        );

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'Upload sertifikat gagal.',
            ], 500);
        }

        $data['file_sertifikat'] = $path;
    }

    try {
        $certificate = $this->createTenantChild($profile->certificates(), $data);
    } catch (\Throwable $e) {
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        throw $e;
    }

    return response()->json([
        'success' => true,
        'message' => 'Sertifikat berhasil disimpan.',
        'data' => $certificate,
    ], 201);
}

public function deleteCertificate(
    NotaryPpatCertificate $certificate
) {
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $certificate->tenant_id === (int) $profile->tenant_id &&
        $certificate->notary_ppat_profile_id === $profile->id,
        403
    );

    $path = $certificate->file_sertifikat;

    $certificate->delete();

    if ($path) {
        Storage::disk('local')->delete($path);
    }

    return response()->json([
        'success' => true,
        'message' => 'Sertifikat berhasil dihapus.',
    ]);
}

public function updateCertificate(
    Request $request,
    NotaryPpatCertificate $certificate
) {
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $certificate->tenant_id === (int) $profile->tenant_id &&
        $certificate->notary_ppat_profile_id === $profile->id,
        403
    );

    $data = $request->validate([
        'nama_kegiatan' => 'required|string|max:255',
        'tanggal_kegiatan' => 'required|date',
        'penyelenggara' => 'nullable|string|max:255',
        'lokasi' => 'nullable|string|max:255',
        'province_id' => 'nullable|exists:provinces,id',
        'regency_id' => 'nullable|exists:regencies,id',
        'jenis_kegiatan' => 'nullable|string|max:255',
        'poin_notaris' => 'required|numeric|min:0',
        'poin_ppat' => 'required|numeric|min:0',
        'file_sertifikat' =>
            'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
    ]);

    $file = $request->file('file_sertifikat');
    unset($data['file_sertifikat']);

    $oldFile = $certificate->file_sertifikat;
    $newFile = null;

    if ($file) {
        $newFile = $file->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/sertifikat',
            'local'
        );

        if (!$newFile) {
            return response()->json([
                'success' => false,
                'message' => 'Upload sertifikat gagal.',
            ], 500);
        }

        $data['file_sertifikat'] = $newFile;
    }

    try {
        $certificate->update($data);
    } catch (\Throwable $e) {
        if ($newFile) {
            Storage::disk('local')->delete($newFile);
        }

        throw $e;
    }

    if ($newFile && $oldFile) {
        Storage::disk('local')->delete($oldFile);
    }

    return response()->json([
        'success' => true,
        'message' => 'Sertifikat berhasil diperbarui.',
        'data' => $certificate->fresh(),
    ]);
}

/*
|--------------------------------------------------------------------------
| POIN 11 - RIWAYAT PENDIDIKAN
|--------------------------------------------------------------------------
*/

// TAMPILKAN RIWAYAT PENDIDIKAN
public function educations()
{
    $profile = $this->tenantProfile()->firstOrFail();

    $educations = $profile->educations()
        ->where('tenant_id', $profile->tenant_id)
        ->orderByDesc('tahun_lulus')
        ->orderByDesc('id')
        ->get();

    $regencies = DB::table('regencies')
        ->whereIn('id', $educations->pluck('regency_id')->filter())
        ->pluck('name', 'id');

    $educations->each(function ($education) use ($regencies) {
        $education->regency_name =
            $regencies->get($education->regency_id)
            ?? '-';
    });

    return response()->json([
        'success' => true,
        'data' => $educations,
    ]);
}

// SIMPAN RIWAYAT PENDIDIKAN
public function storeEducation(Request $request)
{
    $profile = $this->tenantProfile()->firstOrFail();

    $data = $this->validateEducation($request);

    $file = $request->file('file_ijazah');
    unset($data['file_ijazah']);

    $path = null;

    if ($file) {
        $path = $file->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/ijazah',
            'local'
        );

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'Upload ijazah gagal.',
            ], 500);
        }

        $data['file_ijazah'] = $path;
    }

    try {
        $education = $this->createTenantChild($profile->educations(), $data);
    } catch (\Throwable $e) {
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        throw $e;
    }

    return response()->json([
        'success' => true,
        'message' => 'Riwayat pendidikan berhasil disimpan.',
        'data' => $education,
    ], 201);
}

// UPDATE RIWAYAT PENDIDIKAN
public function updateEducation(
    Request $request,
    NotaryPpatEducation $education
) {
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $education->tenant_id === (int) $profile->tenant_id &&
        (string) $education->notary_ppat_profile_id
            === (string) $profile->id,
        403
    );

    $data = $this->validateEducation($request);

    $file = $request->file('file_ijazah');
    unset($data['file_ijazah']);

    $oldFile = $education->file_ijazah;
    $newFile = null;

    if ($file) {
        $newFile = $file->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/ijazah',
            'local'
        );

        if (!$newFile) {
            return response()->json([
                'success' => false,
                'message' => 'Upload ijazah gagal.',
            ], 500);
        }

        $data['file_ijazah'] = $newFile;
    }

    try {
        $education->update($data);
    } catch (\Throwable $e) {
        if ($newFile) {
            Storage::disk('local')->delete($newFile);
        }

        throw $e;
    }

    if ($newFile && $oldFile) {
        Storage::disk('local')->delete($oldFile);
    }

    return response()->json([
        'success' => true,
        'message' => 'Riwayat pendidikan berhasil diperbarui.',
        'data' => $education->fresh(),
    ]);
}

// HAPUS RIWAYAT PENDIDIKAN
public function deleteEducation(NotaryPpatEducation $education)
{
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $education->tenant_id === (int) $profile->tenant_id &&
        (string) $education->notary_ppat_profile_id
            === (string) $profile->id,
        403
    );

    $path = $education->file_ijazah;

    $education->delete();

    if ($path) {
        Storage::disk('local')->delete($path);
    }

    return response()->json([
        'success' => true,
        'message' => 'Riwayat pendidikan berhasil dihapus.',
    ]);
}

// VALIDASI BERSAMA UNTUK TAMBAH DAN EDIT
private function validateEducation(Request $request): array
{
    return $request->validate([
        'jenjang' => [
            'required',
            Rule::in([
                'SD', 'SMP', 'SMA/SMK', 'Diploma',
                'S1', 'S2', 'S3', 'Profesi',
            ]),
        ],
        'institusi' => 'required|string|max:255',
        'fakultas' => 'nullable|string|max:255',
        'jurusan' => 'nullable|string|max:255',
        'gelar' => 'nullable|string|max:255',
        'tahun_masuk' => 'nullable|integer|between:1900,2100',
        'tahun_lulus' => 'nullable|integer|between:1900,2100|gte:tahun_masuk',
        'nomor_ijazah' => 'nullable|string|max:255',
        'tanggal_ijazah' => 'nullable|date',
        'province_id' => [
            'nullable',
            Rule::exists('provinces', 'id'),
        ],
        'regency_id' => [
            'nullable',
            Rule::exists('regencies', 'id')
                ->where(
                    'province_id',
                    $request->input('province_id')
                ),
        ],
        'file_ijazah' => [
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ],
    ]);
}

/*
|--------------------------------------------------------------------------
| POIN 12 - PENGALAMAN KERJA
|--------------------------------------------------------------------------
*/

public function workExperiences()
{
    $profile = $this->tenantProfile()->firstOrFail();

    $experiences = $profile->workExperiences()
        ->where('tenant_id', $profile->tenant_id)
        ->orderByDesc('tanggal_mulai')
        ->orderByDesc('id')
        ->get();

    $regencies = DB::table('regencies')
        ->whereIn(
            'id',
            $experiences->pluck('regency_id')->filter()
        )
        ->pluck('name', 'id');

    $experiences->each(function ($item) use ($regencies) {
        $item->regency_name =
            $regencies->get($item->regency_id) ?? '-';
    });

    return response()->json([
        'success' => true,
        'data' => $experiences,
    ]);
}

public function storeWorkExperience(Request $request)
{
    $profile = $this->tenantProfile()->firstOrFail();

    $data = $this->validateWorkExperience($request);

    unset($data['file_pengalaman']);

    if ($request->boolean('masih_bekerja')) {
        $data['tanggal_selesai'] = null;
    }

    $path = null;

    if ($request->hasFile('file_pengalaman')) {
        $path = $request->file('file_pengalaman')->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/pengalaman-kerja',
            'local'
        );

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'Upload dokumen gagal.',
            ], 500);
        }

        $data['file_pengalaman'] = $path;
    }

    try {
        $experience = $this->createTenantChild($profile->workExperiences(), $data);
    } catch (\Throwable $e) {
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        throw $e;
    }

    return response()->json([
        'success' => true,
        'message' => 'Pengalaman kerja berhasil disimpan.',
        'data' => $experience,
    ], 201);
}

public function updateWorkExperience(
    Request $request,
    NotaryPpatWorkExperience $experience
) {
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $experience->tenant_id === (int) $profile->tenant_id &&
        (string) $experience->notary_ppat_profile_id
            === (string) $profile->id,
        403
    );

    $data = $this->validateWorkExperience($request);

    unset($data['file_pengalaman']);

    if ($request->boolean('masih_bekerja')) {
        $data['tanggal_selesai'] = null;
    }

    $oldFile = $experience->file_pengalaman;
    $newFile = null;

    if ($request->hasFile('file_pengalaman')) {
        $newFile = $request->file('file_pengalaman')->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/pengalaman-kerja',
            'local'
        );

        if (!$newFile) {
            return response()->json([
                'success' => false,
                'message' => 'Upload dokumen gagal.',
            ], 500);
        }

        $data['file_pengalaman'] = $newFile;
    }

    try {
        $experience->update($data);
    } catch (\Throwable $e) {
        if ($newFile) {
            Storage::disk('local')->delete($newFile);
        }

        throw $e;
    }

    if ($newFile && $oldFile) {
        Storage::disk('local')->delete($oldFile);
    }

    return response()->json([
        'success' => true,
        'message' => 'Pengalaman kerja berhasil diperbarui.',
        'data' => $experience->fresh(),
    ]);
}

public function deleteWorkExperience(
    NotaryPpatWorkExperience $experience
) {
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $experience->tenant_id === (int) $profile->tenant_id &&
        (string) $experience->notary_ppat_profile_id
            === (string) $profile->id,
        403
    );

    $path = $experience->file_pengalaman;

    $experience->delete();

    if ($path) {
        Storage::disk('local')->delete($path);
    }

    return response()->json([
        'success' => true,
        'message' => 'Pengalaman kerja berhasil dihapus.',
    ]);
}

private function validateWorkExperience(Request $request): array
{
    

    return $request->validate([
        'jenis' => [
            'required',
            Rule::in([
                'Kantor Notaris',
                'Kantor PPAT',
                'Kantor Hukum/Advokat',
                'Instansi Pemerintah',
                'Perbankan/Lembaga Keuangan',
                'Perusahaan Swasta',
                'Akademisi',
                'Lainnya',
            ]),
        ],
        'instansi' => 'required|string|max:255',
        'jabatan' => 'required|string|max:255',
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => [
            'nullable',
            'date',
            'after_or_equal:tanggal_mulai',
        ],
        'masih_bekerja' => 'required|boolean',
        'province_id' => [
            'required',
            Rule::exists('provinces', 'id'),
        ],
        'regency_id' => [
            'required',
            Rule::exists('regencies', 'id')
                ->where('province_id', $request->input('province_id')),
        ],
        'uraian' => 'nullable|string|max:10000',
        'file_pengalaman' => [
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ],
    ]);
}

/*
|--------------------------------------------------------------------------
| POIN 13 - RIWAYAT REKANAN BANK / LEMBAGA KEUANGAN
|--------------------------------------------------------------------------
*/

public function bankPartners()
{
    $profile = $this->tenantProfile()->firstOrFail();

    $partners = $profile->bankPartners()
        ->where('tenant_id', $profile->tenant_id)
        ->orderByDesc('tanggal_mulai')
        ->orderByDesc('id')
        ->get();

    $regencies = DB::table('regencies')
        ->whereIn(
            'id',
            $partners->pluck('regency_id')->filter()->unique()
        )
        ->pluck('name', 'id');

    $partners->each(function ($partner) use ($regencies) {
        $partner->regency_name =
            $regencies->get($partner->regency_id) ?? '-';
    });

    return response()->json([
        'success' => true,
        'data' => $partners,
    ]);
}

public function storeBankPartner(Request $request)
{
    $profile = $this->tenantProfile()->firstOrFail();

    $data = $this->validateBankPartner($request);

    $file = $request->file('file_pks');
    unset($data['file_pks']);

    $path = null;

    if ($file) {
        $path = $file->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/pks-bank',
            'local'
        );

        if (!$path) {
            return response()->json([
                'success' => false,
                'message' => 'Upload dokumen PKS gagal.',
            ], 500);
        }

        $data['file_pks'] = $path;
    }

    try {
        $partner = $this->createTenantChild($profile->bankPartners(), $data);
    } catch (\Throwable $e) {
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        throw $e;
    }

    return response()->json([
        'success' => true,
        'message' => 'Rekanan bank berhasil disimpan.',
        'data' => $partner,
    ], 201);
}

public function updateBankPartner(
    Request $request,
    NotaryPpatBankPartner $partner
) {
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $partner->tenant_id === (int) $profile->tenant_id &&
        (string) $partner->notary_ppat_profile_id
            === (string) $profile->id,
        403
    );

    $data = $this->validateBankPartner($request);

    $file = $request->file('file_pks');
    unset($data['file_pks']);

    $oldFile = $partner->file_pks;
    $newFile = null;

    if ($file) {
        $newFile = $file->store(
            'notaris-ppat/tenant-' . $this->tenantId() . '/pks-bank',
            'local'
        );

        if (!$newFile) {
            return response()->json([
                'success' => false,
                'message' => 'Upload dokumen PKS gagal.',
            ], 500);
        }

        $data['file_pks'] = $newFile;
    }

    try {
        $partner->update($data);
    } catch (\Throwable $e) {
        if ($newFile) {
            Storage::disk('local')->delete($newFile);
        }

        throw $e;
    }

    if ($newFile && $oldFile) {
        Storage::disk('local')->delete($oldFile);
    }

    return response()->json([
        'success' => true,
        'message' => 'Rekanan bank berhasil diperbarui.',
        'data' => $partner->fresh(),
    ]);
}

public function deleteBankPartner(
    NotaryPpatBankPartner $partner
) {
    $profile = $this->tenantProfile()->firstOrFail();

    abort_unless(
        (int) $partner->tenant_id === (int) $profile->tenant_id &&
        (string) $partner->notary_ppat_profile_id
            === (string) $profile->id,
        403
    );

    $path = $partner->file_pks;

    $partner->delete();

    if ($path) {
        Storage::disk('local')->delete($path);
    }

    return response()->json([
        'success' => true,
        'message' => 'Rekanan bank berhasil dihapus.',
    ]);
}

private function validateBankPartner(Request $request): array
{
    return $request->validate([
        'jenis' => [
            'required',
            Rule::in([
                'Bank Pemerintah',
                'Bank Swasta',
                'Bank Pembangunan Daerah',
                'Bank Syariah',
                'BPR/BPRS',
                'Perusahaan Pembiayaan',
                'Lembaga Keuangan Lainnya',
            ]),
        ],

        'nama' => 'required|string|max:255',
        'cabang' => 'nullable|string|max:255',
        'nomor_pks' => 'nullable|string|max:255',

        'status' => [
            'required',
            Rule::in([
                'Aktif',
                'Berakhir',
                'Ditangguhkan',
            ]),
        ],

        'tanggal_mulai' => 'required|date',
        'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',

        'province_id' => [
            'required',
            Rule::exists('provinces', 'id'),
        ],

        'regency_id' => [
            'required',
            Rule::exists('regencies', 'id')
                ->where(
                    'province_id',
                    $request->input('province_id')
                ),
        ],

        'pic' => 'nullable|string|max:255',
        'telepon' => 'nullable|string|max:30',
        'keterangan' => 'nullable|string',

        'file_pks' => [
            'nullable',
            'file',
            'mimes:pdf,jpg,jpeg,png',
            'max:5120',
        ],
    ]);
}

/*
|--------------------------------------------------------------------------
| SIMPAN DATA UTAMA NOTARIS & PPAT
|--------------------------------------------------------------------------
*/


public function store(Request $request)
{
    $profile = $this->tenantProfile()->first();

    if (!$profile) {
        return response()->json([
            'success' => false,
            'message' => 'Profil belum tersedia. Simpan Identitas Pribadi terlebih dahulu.',
        ], 422);
    }

    return response()->json([
        'success' => true,
        'message' => 'Data Notaris & PPAT telah tersimpan melalui masing-masing bagian.',
    ]);
}

/*
|--------------------------------------------------------------------------
| PREVIEW PROFIL NOTARIS & PPAT
|--------------------------------------------------------------------------
*/

public function profile()
{
    $profile = $this->tenantProfile()
    ->with([
        'certificates' => fn ($q) => $q->where('tenant_id', $this->tenantId()),
        'educations' => fn ($q) => $q->where('tenant_id', $this->tenantId()),
        'workExperiences' => fn ($q) => $q->where('tenant_id', $this->tenantId()),
        'bankPartners' => fn ($q) => $q->where('tenant_id', $this->tenantId()),
    ])
    ->firstOrFail();

    return view(
        'input-data.notaris-ppat.profile-notaris',
        compact('profile')
    );
}

}
