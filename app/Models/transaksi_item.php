<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('transaksi_items')]
#[Fillable(['id', 'transaksi_id', 'produk_id', 'jumlah', 'harga_satuan', 'total_harga'])]
class transaksi_item extends Model
{
    public function transaksi()
    {
        return $this->belongsTo(transaksi::class);
    }

    public function produk()
    {
        return $this->belongsTo(produk::class);
    }
}
