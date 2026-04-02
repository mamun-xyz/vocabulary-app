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
        Schema::create('words', function (Blueprint $table) {
            $table->id();
            $table->integer('serial_number')->unique()->comment('Word rank by frequency (1-30000)');
            $table->string('english_word', 100)->unique()->index();
            $table->text('bengali_meaning')->nullable()->comment('Bengali translation');
            $table->string('bengali_pronunciation', 255)->nullable()->comment('Pronunciation in Bengali/Banglish');
            $table->text('example_sentence')->nullable()->comment('Example sentence in English');
            $table->text('example_sentence_bengali')->nullable()->comment('Example sentence in Bengali');
            $table->integer('word_frequency_rank')->index()->comment('Same as serial_number, for sorting');
            $table->enum('difficulty_level', ['easy', 'medium', 'hard'])->default('medium')->index();
            $table->string('word_type', 50)->nullable()->comment('noun, verb, adjective, etc.');
            $table->boolean('is_active')->default(true)->comment('For admin to hide/show words');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('words');
    }
};