<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CpuTypeResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'code' => $this->cpu_type_code,
            'name' => $this->type_cpu,
        ];
    }
}
