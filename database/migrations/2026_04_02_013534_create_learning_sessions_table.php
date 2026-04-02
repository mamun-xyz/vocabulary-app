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
        Schema::create('learning_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->date('session_date')->index();
            $table->integer('new_words_learned')->default(0);
            $table->integer('words_revised')->default(0);
            $table->integer('total_time_minutes')->default(0)->comment('Time spent in minutes');
            $table->integer('correct_answers')->default(0);
            $table->integer('wrong_answers')->default(0);
            
            // Streak tracking
            $table->boolean('goal_achieved')->default(false)->comment('Did user meet daily target?');
            
            $table->timestamps();
            
            // One session per user per day
            $table->unique(['user_id', 'session_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_sessions');
    }
};