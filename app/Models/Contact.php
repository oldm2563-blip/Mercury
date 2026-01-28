<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'full_name',
        'number',
        'email',
        'group_id',
    ];

    public function group(){
        return $this->belongsTo(Group::class, 'group_id');
    }
}
