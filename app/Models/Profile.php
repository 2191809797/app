<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    //
    protected $guarded=['id']; //عكس fillable

    public function user()
    {
        return $this->belongsto(user::class);
    }
}
