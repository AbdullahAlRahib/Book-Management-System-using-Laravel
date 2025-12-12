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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title', length:255);
            $table->string('author',length:255);
            $table->text('short_description');
            $table->string('isbn',length:13);
            $table->smallInteger('stock')->default(value: 0);
            $table->float('price',  8, 2);
            $table->integer('publication_year');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
