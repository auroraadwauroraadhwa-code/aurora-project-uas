<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProgressDiet extends Model
{
    use HasFactory;

    protected $table = 'progress_diet';

    protected $fillable = [
        'user_id',
        'tanggal',
        'berat_badan',
        'bmi',
        'catatan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}