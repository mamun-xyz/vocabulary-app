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
        Schema::create('user_word_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('word_id')->constrained()->onDelete('cascade');
            
            // Learning status
            $table->enum('status', ['unknown', 'learning', 'known', 'hard', 'easy'])->default('unknown')->index();
            
            // Timestamps for tracking
            $table->timestamp('first_learned_at')->nullable()->comment('When user first saw this word');
            $table->timestamp('marked_known_at')->nullable()->comment('When marked as known');
            $table->timestamp('last_reviewed_at')->nullable()->comment('Last time user reviewed');
            $table->date('next_revision_date')->nullable()->index()->comment('Next scheduled review date');
            
            // Counters
            $table->integer('revision_count')->default(0)->comment('How many times reviewed');
            $table->integer('correct_count')->default(0)->comment('How many times answered correctly');
            $table->integer('wrong_count')->default(0)->comment('How many times answered wrong');
            
            // Performance metrics
            $table->integer('confidence_score')->default(0)->comment('0-100, calculated from performance');
            
            $table->timestamps();
            
            // Composite unique index (one record per user per word)
            $table->unique(['user_id', 'word_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_word_progress');
    }
};