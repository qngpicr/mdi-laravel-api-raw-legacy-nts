<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CpuType extends Model
{
    protected $table = 'cpu_type';
    protected $primaryKey = 'cpu_type_code';
    public $incrementing = false; // 문자열 PK일 경우
    protected $keyType = 'string';

    protected $fillable = ['cpu_type_code', 'type_cpu'];

    // 관계: CPU 타입 → CPU들
    public function cpus()
    {
        return $this->hasMany(Cpu::class, 'cpu_type_code', 'cpu_type_code');
    }
}
