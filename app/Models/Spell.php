<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spell extends Model
{
    protected $fillable = ['title', 'description', 'completed'];

    protected function casts(): array
    {
        return ['completed' => 'boolean'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}