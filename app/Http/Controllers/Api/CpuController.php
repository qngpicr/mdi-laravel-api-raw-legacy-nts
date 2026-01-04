<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CpuService; // 서비스 클래스 (별도 작성)
use Illuminate\Http\JsonResponse;

class CpuController extends Controller
{
    protected CpuService $cpuService;

    public function __construct(CpuService $cpuService)
    {
        // Laravel은 의존성 주입(DI Container)을 자동 지원
        $this->cpuService = $cpuService;
    }

    // GET /api/cpus
    public function index(): JsonResponse
    {
        $cpus = $this->cpuService->getCpuList();
        return response()->json($cpus);
    }

    // GET /api/cpus/{id}
    public function show(int $id): JsonResponse
    {
        $cpu = $this->cpuService->getCpuById($id);

        if ($cpu) {
            return response()->json($cpu);
        }

        return response()->json(['error' => 'CPU not found'], 404);
    }

    // GET /api/cpus/name/{name}
    public function byName(string $name): JsonResponse
    {
        $cpu = $this->cpuService->getCpuByName($name);

        if ($cpu) {
            return response()->json($cpu);
        }

        return response()->json(['error' => 'CPU not found'], 404);
    }

    // GET /api/cpus/search/{name}
    public function searchByName(string $name): JsonResponse
    {
        $cpus = $this->cpuService->getCpuListByName($name);
        return response()->json($cpus);
    }

    // GET /api/cpus/hot
    public function hot(): JsonResponse
    {
        $cpus = $this->cpuService->getHotCpuList();
        return response()->json($cpus);
    }

    // GET /api/cpus/manufacturer/{manf}
    public function byManufacturer(string $manf): JsonResponse
    {
        $cpus = $this->cpuService->getCpuListByManufacturer($manf);
        return response()->json($cpus);
    }

    // GET /api/cpus/core/{core}
    public function byCore(int $core): JsonResponse
    {
        $cpus = $this->cpuService->getCpuListByCore($core);
        return response()->json($cpus);
    }

    // GET /api/cpus/thread/{thread}
    public function byThread(int $thread): JsonResponse
    {
        $cpus = $this->cpuService->getCpuListByThread($thread);
        return response()->json($cpus);
    }

    // GET /api/cpus/release/{year}
    public function byRelease(int $year): JsonResponse
    {
        $cpus = $this->cpuService->getCpuListByRelease($year);
        return response()->json($cpus);
    }

    // GET /api/cpus/distribution
    public function distribution(): JsonResponse
    {
        $stats = $this->cpuService->getCoreCpuDistribution();
        return response()->json($stats);
    }
}
