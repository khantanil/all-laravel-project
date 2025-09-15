<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentsTable extends Migration
{
    public function up()
    {
        // Create students table
        Schema::create('students', function (Blueprint $table) {
            $table->increments('id'); // use increments() in Laravel 5.6
            $table->string('name');
            $table->string('age');
            $table->string('gender');
        });

        // Create contacts table
        Schema::create('contacts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('email')->unique();
            $table->string('phone');
            $table->string('address');
            $table->string('city');

            // Foreign key setup for Laravel 5.6
            $table->unsignedInteger('student_id');
            $table->foreign('student_id')
                  ->references('id')->on('students')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('contacts');
        Schema::dropIfExists('students');
    }
}
