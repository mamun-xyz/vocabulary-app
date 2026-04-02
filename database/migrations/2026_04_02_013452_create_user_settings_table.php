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
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            
            // Daily learning targets
            $table->integer('daily_new_words_target')->default(10)->comment('New words to learn per day');
            $table->integer('daily_revision_target')->default(20)->comment('Words to review per day');
            
            // Yearly goal
            $table->integer('yearly_words_goal')->default(3650)->comment('Total words target for year');
            $table->date('goal_start_date')->nullable()->comment('When user started their goal');
            
            // Revision settings
            $table->integer('revision_interval_days')->default(6)->comment('Review words after X days');
            $table->enum('revision_day', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'])->default('friday')->comment('Which day for weekly revision');
            
            // Notification preferences
            $table->boolean('daily_reminder_enabled')->default(true);
            $table->time('daily_reminder_time')->default('09:00:00');
            
            // Learning preferences
            $table->enum('difficulty_preference', ['easy_first', 'hard_first', 'mixed'])->default('easy_first');
            $table->boolean('show_bengali_pronunciation')->default(true);
            $table->boolean('auto_play_pronunciation')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};