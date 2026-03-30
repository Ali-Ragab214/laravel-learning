<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id('person_id');
            $table->timestamps();
            $table->integer('age');
            $table->string('email')->unique()->nullable(false);
            $table->string('password');
            $table->decimal('salary', 10, 2);
            $table->string('name');
            $table->string('adress');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('people');
    }
};
