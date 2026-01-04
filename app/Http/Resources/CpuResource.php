<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CpuResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'       => (int) $this->id_cpu,
            'name'     => $this->name_cpu,
            'release'  => (int) $this->release_cpu,
            'core'     => (int) $this->core_cpu,
            'thread'   => (int) $this->thread_cpu,
            'maxghz'   => (float) $this->maxghz_cpu,
            'minghz'   => (float) $this->minghz_cpu,
            'choice'   => (int) $this->choice_cpu,
            'typeCode' => $this->cpu_type_code,
            'typeName' => $this->type_cpu,
            'manfCode' => $this->cpu_manf_code,
            'manfName' => $this->manf_cpu,
        ];
    }
}
