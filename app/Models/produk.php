<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('produks')]
#[Fillable(['id', 'kode_produk', 'nama', 'kategori_id', 'harga_beli', 'harga_jual', 'stok', 'stok_minimal', 'satuan', 'barcode', 'aktif'])]
class produk extends Model
{
    public function kategori()
    {
        return $this->belongsTo(kategori::class);
    }

    public function transaksi_item()
    {
        return $this->hasMany(transaksi_item::class);
    }
}
