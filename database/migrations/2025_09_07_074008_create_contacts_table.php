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
    public function up()
    {
        Schema::create('contacts', function (Blueprint $table) {// membuat table contacts
            $table->id();
            $table->string('phone');
            $table->string('email');
            $table->string('address');
            $table->foreignId('student_id')->constrained('students')->cascadeOnUpdate()->cascadeOnDelete();//syntax untuk menambahkan foreign key
            $table->timestamps();
        });
        // setiap setesai code table pastiin buat di migrate (php artisan migrate) biar tabelnya kebuat
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contacts');
    }
};
