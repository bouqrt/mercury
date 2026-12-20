<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'user_id'];

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
}
