<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\MenuMakanan;

class KategoriMakanan extends Model
{
    use HasFactory;

    protected $table = 'kategori_makanan';

    protected $fillable = [
        'nama_kategori'
    ];

    public function menuMakanan()
    {
        return $this->hasMany(MenuMakanan::class, 'kategori_id');
    }
}