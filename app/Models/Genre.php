<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    //
    protected $fillable = ['name'];
    public function books()
    {
        // Define the relationship with the Book model
        return $this->hasMany(Book::class);
    }
}
