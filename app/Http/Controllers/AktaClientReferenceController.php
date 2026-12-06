<?php
namespace App\Http\Controllers;

use App\Services\Akta\ClientIdentityService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

final class AktaClientReferenceController extends Controller
{
    public function index(Request $request, ClientIdentityService $service): JsonResponse
    {
        if ($request->boolean('browse')) {
            $v = $request->validate(['q'=>'nullable|string|max:200','page'=>'nullable|integer|min:1|max:100000']);
            return response()->json($service->browse($v['q'] ?? '', (int)($v['page'] ?? 1)))->header('Cache-Control','private, no-store');
        }
        $data = $request->validate(['q' => 'required|string|min:2|max:200']);
        return response()->json(['data' => $service->search($data['q'])])->header('Cache-Control', 'private, no-store');
    }

    public function show(ClientIdentityService $service, string $id): JsonResponse
    {
        abort_unless(filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false, 404);
        return response()->json(['data' => $service->snapshot((int) $id)])->header('Cache-Control', 'private, no-store');
    }
}
