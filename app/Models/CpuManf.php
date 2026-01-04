<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CpuManf extends Model
{
    protected $table = 'cpu_manf_brand';
    protected $primaryKey = 'cpu_manf_code';
    public $incrementing = false; // 문자열 PK일 경우
    protected $keyType = 'string';

    protected $fillable = ['cpu_manf_code', 'manf_cpu'];

    // 관계: 제조사 → CPU들
    public function cpus()
    {
        return $this->hasMany(Cpu::class, 'cpu_manf_code', 'cpu_manf_code');
    }
}
