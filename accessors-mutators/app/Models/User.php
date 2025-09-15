<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = ['first_name', 'last_name', 'email'];

    // Mutator: Store the data in lowercase (wrong format)
    public function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = strtolower($value); // Store in lowercase
    }

    public function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = strtolower($value); 
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value); 
    }

    // Accessor: Retrieve the data in the correct format 
    public function getFirstNameAttribute($value)
    {
        return ucfirst($value); // Capitalize the first letter
    }

    public function getLastNameAttribute($value)
    {
        return ucfirst($value);
    }

    public function getEmailAttribute($value)
    {
        return $value; 
    }
}

