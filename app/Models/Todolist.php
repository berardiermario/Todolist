<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todolist extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'is_completed',
    ];
    
    protected $casts = [
        'is_completed' => 'boolean',
    ];

   // Relation : une todo appartient à un utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }



}
