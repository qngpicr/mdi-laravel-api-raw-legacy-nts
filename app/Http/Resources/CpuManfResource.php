<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CpuManfResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'code' => $this->cpu_manf_code,
            'name' => $this->manf_cpu,
        ];
    }
}
