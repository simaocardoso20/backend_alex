<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Permitir que estes campos sejam preenchidos via mass assignment
    protected $fillable = [
        'name',
        'estimated_price',
        'paid_price',
        'user_id'
    ];

    // Relação com User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
