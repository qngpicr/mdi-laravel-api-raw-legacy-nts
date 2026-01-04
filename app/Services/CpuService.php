<?php

namespace App\Services;

use App\Models\Cpu; // Laravel에서는 Eloquent Model 사용
use Illuminate\Support\Collection;

class CpuService
{
    protected Cpu $cpuModel;

    public function __construct(Cpu $cpuModel)
    {
        // Laravel은 의존성 주입(DI Container)을 지원
        $this->cpuModel = $cpuModel;
    }

    public function getTotalCpuCount(): int
    {
        return $this->cpuModel->count();
    }

    /** @return Collection */
    public function getCpuList(): Collection
    {
        return $this->cpuModel->all();
    }

    public function getCpuById(int $cpuId): ?Cpu
    {
        return $this->cpuModel->find($cpuId);
    }

    public function getCpuByName(string $nameCpu): ?Cpu
    {
        return $this->cpuModel->where('name', $nameCpu)->first();
    }

    /** @return Collection */
    public function getCpuListByName(string $nameCpu): Collection
    {
        return $this->cpuModel->where('name', 'like', "%{$nameCpu}%")->get();
    }

    /** @return Collection */
    public function getHotCpuList(): Collection
    {
        return $this->cpuModel->where('is_hot', true)->get();
    }

    /** @return Collection */
    public function getCpuListByManufacturer(string $manfCpu): Collection
    {
        return $this->cpuModel->where('manufacturer', $manfCpu)->get();
    }

    /** @return Collection */
    public function getCpuListByCore(int $coreCpu): Collection
    {
        return $this->cpuModel->where('cores', $coreCpu)->get();
    }

    /** @return Collection */
    public function getCpuListByThread(int $threadCpu): Collection
    {
        return $this->cpuModel->where('threads', $threadCpu)->get();
    }

    /** @return Collection */
    public function getCpuListByRelease(int $releaseCpu): Collection
    {
        return $this->cpuModel->whereYear('release_date', $releaseCpu)->get();
    }

    /** @return array */
    public function getCoreCpuDistribution(): array
    {
        return $this->cpuModel
            ->selectRaw('cores, COUNT(*) as count')
            ->groupBy('cores')
            ->pluck('count', 'cores')
            ->toArray();
    }
}
