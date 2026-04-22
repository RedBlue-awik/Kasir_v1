<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('kategoris')]
#[Fillable(['id', 'nama', 'slug'])]
class kategori extends Model
{
    public function produk()
    {
        return $this->hasMany(produk::class);
    }
}
