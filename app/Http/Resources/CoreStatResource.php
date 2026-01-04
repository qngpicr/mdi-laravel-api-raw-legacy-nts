<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CoreStatResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'core'  => (int) $this->core_cpu,
            'total' => (int) $this->count,
        ];
    }
}
