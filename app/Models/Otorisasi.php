<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otorisasi extends Model
{
    // Nama tabel
    protected $table = 't_otorisasi';

    // Primary key
    protected $primaryKey = 'id';

    // Auto increment
    public $incrementing = true;

    // Timestamps aktif (created_at & updated_at)
    public $timestamps = true;

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'jabatan',
        'nama',
        'file_ttd',
    ];
}
