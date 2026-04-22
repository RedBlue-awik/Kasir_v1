<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('pelanggans')]
#[Fillable(['id', 'nama', 'phone'])]
class pelanggan extends Model
{
    public function transaksi()
    {
        return $this->hasMany(transaksi::class);
    }
}
