<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembelian extends Model
{
    protected $table = 'pembelian';

    protected $fillable = [
        'kode_pembelian',
        'tanggal',
        'supplier_id',
        'keterangan',
        'total'
    ];

    protected static function booted()
    {
        static::creating(function ($data) {
            $data->kode_pembelian = 'PB-' . date('Ymd') . '-' . rand(1000,9999);
        });
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function pembelianBarang()
    {
        return $this->hasMany(PembelianBarang::class);
    }
}