<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApiPandawaTestimoniPenilaianSkp extends Model
{
    use HasFactory;

    public $table = 'api_pandawa_testimoni_penilaian_skp';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'create_uid',
        'write_uid',
        'name',
        'nilai',
        'pesan',
        'waktu',
        'create_date',
        'write_date',
    ];
}
