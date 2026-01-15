<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeOwner extends Model
{
    use HasFactory;

    protected $table = 'tipe_owners';

    protected $fillable = [
        'name',
        'description',
        'max_email',
        'max_members',
    ];
}
