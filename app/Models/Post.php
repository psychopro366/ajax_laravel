<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

  
    /**
    * The attributes that are mass assignable
    *
    * @return array
    */
    protected $fillable = [
    	'data'
    ];


    /**
     * Get the user's first name.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */

    //The solution is to and cast for the column in the model.
    protected $casts = [
        'data' => 'object'
    ];
    

    
}
