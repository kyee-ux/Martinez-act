<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pets extends Model
{
    use HasFactory;

    protected $fillable = ['shelter_id', 'name', 'type', 'age', 'adopted'];

    public function shelter()
    {
        return $this->belongsTo(Shelter::class);
    }

    public function adopter()
    {
        return $this->hasOne(Adopter::class);
    }
}
