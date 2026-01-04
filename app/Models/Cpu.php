<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cpu extends Model
{
    protected $table = 'cpu';
    protected $primaryKey = 'id_cpu';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name_cpu','release_cpu','core_cpu','thread_cpu',
        'maxghz_cpu','minghz_cpu','choice_cpu',
        'cpu_type_code','cpu_manf_code'
    ];

    // 관계: CPU → 제조사
    public function manufacturer()
    {
        return $this->belongsTo(CpuManf::class, 'cpu_manf_code', 'cpu_manf_code');
    }

    // 관계: CPU → 타입
    public function type()
    {
        return $this->belongsTo(CpuType::class, 'cpu_type_code', 'cpu_type_code');
    }
}
