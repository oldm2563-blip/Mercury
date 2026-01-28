<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function contact(){
        return $this->hasMany(Contact::class, 'group_id');
    }
}
