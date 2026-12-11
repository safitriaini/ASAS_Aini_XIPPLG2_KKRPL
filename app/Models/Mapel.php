<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapel';
    protected $primaryKey = 'id_mapel';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_mapel',
        'nama_mata_pelajaran',
        'lab',
    ];

    public function gurus()
    {
        return $this->hasMany(Guru::class, 'id_mapel', 'id_mapel');
    }
}