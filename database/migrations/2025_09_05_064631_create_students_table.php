<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() //up apa yang kita lakukan saat di run
    {
        Schema::create('students', function (Blueprint $table) { //membuat table
            $table->id();
            $table->string('name');
            $table->integer('score');
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnUpdate()->cascadeOnDelete();//syntax untuk menambahkan foreign key
            //karena tabel students dibuat lebih dulu dibanting tabel teachers maka gaada teacher_id di table students
            //maka dari itu harus dilakukan (php artisan migrate:fresh), jangan lupa tgl migrationnya di rename dulu karena laravel ngerunnya dari atas sesuai table yang pertama kali dibuat
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() //apa yang akan terjadi jika di reverse, tabel nya akan di delete
    {
        Schema::dropIfExists('students');
    }
};
