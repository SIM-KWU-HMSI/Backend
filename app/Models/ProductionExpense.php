<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'kategori',
        'keterangan',
        'jumlah',
    ];
}
