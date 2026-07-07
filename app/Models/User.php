<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\ProgramDiet;
use App\Models\ProgressDiet;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'program_diet_id',
        'name',
        'email',
        'password',
        'role',
        'umur',
        'jenis_kelamin',
        'tinggi_badan',
        'berat_badan',
        'target_berat',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function progressDiet()
    {
        return $this->hasMany(ProgressDiet::class);
    }

    public function programDiet()
    {
        return $this->belongsTo(ProgramDiet::class);
    }
}