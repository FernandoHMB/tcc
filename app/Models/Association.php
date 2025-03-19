<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Association extends Model
{
    use HasFactory;
    protected $fillable = [
        'description',
        'acronym',
        'user_id',
        'id'
    ];
    public function users(){
        return $this->hasMany(User::class);
    }
}
