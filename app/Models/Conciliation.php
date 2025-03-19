<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conciliation extends Model
{
    use HasFactory;
    protected $fillable = [
        'init',
        'finish',
        'closing',
        'user_id',
        'month'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function flow(){
        return $this->hasMany(Flow::class);
    }
}
