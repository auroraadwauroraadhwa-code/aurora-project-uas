<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramDiet extends Model
{
    use HasFactory;

    protected $table = 'program_diet';

    protected $fillable = [
        'nama_program',
        'deskripsi',
    ];

    public function menuMakanan()
    {
        return $this->belongsToMany(
            MenuMakanan::class,
            'program_menu',
            'program_diet_id',
            'menu_makanan_id'
        );
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}