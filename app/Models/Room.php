<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'rooms';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'room_number',
        'type',
        'price',
        'status',
        'tenant_name', // Kolom baru harus ada di sini
    ];
}