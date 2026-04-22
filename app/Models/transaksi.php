<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('transaksis')]
#[Fillable(['id', 'pelanggan_id', 'subtotal_sebelum_diskon', 'diskon_persen', 'diskon_nominal', 'total_harga', 'total_bayar', 'kembalian', 'status', 'metode_bayar'])]
class transaksi extends Model
{
    public function transaksi_item()
    {
        return $this->hasMany(transaksi_item::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(pelanggan::class);
    }
}
