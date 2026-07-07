<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuMakanan extends Model
{
    use HasFactory;

    protected $table = 'menu_makanan';

    protected $fillable = [
        'kategori_id',
        'nama_menu',
        'kalori',
        'protein',
        'karbohidrat',
        'lemak',
        'deskripsi',
        'gambar'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriMakanan::class, 'kategori_id');
    }

    public function programDiet()
    {
        return $this->belongsToMany(
            ProgramDiet::class,
            'program_menu',
            'menu_makanan_id',
            'program_diet_id'
        );
    }
}