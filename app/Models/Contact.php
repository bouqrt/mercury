<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'user_id', 'group_id', 'favorite', 'company'];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
