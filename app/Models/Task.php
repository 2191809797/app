<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    //
    protected $fillable=['title','description','prioraty','user_id'];

    public function user()
    {
        return $this->belongsto(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class,'category_task');
    }
}
