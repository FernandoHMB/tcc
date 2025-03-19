<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flow extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile',
        'id',
        'cash',
        'date',
        'description',
        'path',
        'user_id',
        'type_id'
    ];
    public function type(){
        return $this->belongsTo(Type::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

    public function conciliation(){
        return $this->belongsTo(Conciliation::class);
    }
}
