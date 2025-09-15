<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $guarded = [];
    public $timestamps = false; // If you don't want timestamps in the contacts table
    
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
