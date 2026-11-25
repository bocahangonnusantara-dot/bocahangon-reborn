<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class WilayahController extends Controller
{
    public function provinces(): JsonResponse
    {
        return response()->json(
            DB::table('provinces')
                ->select('id', 'name')
                ->orderBy('name')
                ->get()
        );
    }

    public function regencies($provinceId): JsonResponse
    {
        return response()->json(
            DB::table('regencies')
                ->select('id', 'name')
                ->where('province_id', $provinceId)
                ->orderBy('name')
                ->get()
        );
    }

    public function districts($regencyId): JsonResponse
    {
        return response()->json(
            DB::table('districts')
                ->select('id', 'name')
                ->where('regency_id', $regencyId)
                ->orderBy('name')
                ->get()
        );
    }

    public function villages($districtId): JsonResponse
    {
        return response()->json(
            DB::table('villages')
                ->select('id', 'name')
                ->where('district_id', $districtId)
                ->orderBy('name')
                ->get()
        );
    }
}
