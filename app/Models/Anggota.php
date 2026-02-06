<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_anggota',
        'nama',
        'tanggal_lahir',
    ];
    protected $casts = [
    'tanggal_lahir' => 'date',
];
}
