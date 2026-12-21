<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'completed'])]
class Todo extends Model
{
    // protected $fillable = [
    //     'title', 
    //     'description', 
    //     'completed'
    // ];




    protected function casts()
    {
        return [
            'completed' => 'boolean',
        ];
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
}
