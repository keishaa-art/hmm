<?php

namespace App\Models;

use App\Models\Alats;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Peminjaman extends Model 
{
    protected $table = 'peminjamans';
    protected $fillable = [
        'id_alat',
        'nama_peminjam',
        'tgl_pinjam',
        'tgl_kembali',
        'kondisi',
        'status',
    ];

    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class, 'id_alat');
    }
}
