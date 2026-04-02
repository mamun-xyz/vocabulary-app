<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class WordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filePath = public_path('words/30k.txt');
        
        // Check if file exists
        if (!File::exists($filePath)) {
            $this->command->error('❌ File not found: public/words/30k.txt');
            return;
        }
        
        $this->command->info('📖 Reading words from public/words/30k.txt...');
        
        // Clear existing data (optional - comment out if you want to keep old data)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('words')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->command->info('🗑️  Cleared existing words...');
        
        // Read file content
        $content = File::get($filePath);
        $lines = explode("\n", $content);
        
        $words = [];
        $serial = 1;
        $batchSize = 1000; // Insert 1000 words at a time for performance
        
        foreach ($lines as $line) {
            // Remove tabs, spaces, and newlines
            $word = trim($line);
            
            // Skip empty lines
            if (empty($word)) {
                continue;
            }
            
            // Determine difficulty based on frequency rank
            $difficulty = $this->assignDifficulty($serial);
            
            // Prepare data
            $words[] = [
                'serial_number' => $serial,
                'english_word' => $word,
                'word_frequency_rank' => $serial,
                'difficulty_level' => $difficulty,
                'bengali_meaning' => null,
                'bengali_pronunciation' => null,
                'example_sentence' => null,
                'example_sentence_bengali' => null,
                'word_type' => null,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            // Batch insert every 1000 words for better performance
            if (count($words) >= $batchSize) {
                DB::table('words')->insert($words);
                $this->command->info("✅ Inserted {$serial} words...");
                $words = []; // Reset array
            }
            
            $serial++;
        }
        
        // Insert remaining words (if any)
        if (!empty($words)) {
            DB::table('words')->insert($words);
            $this->command->info("✅ Inserted " . ($serial - 1) . " words...");
        }
        
        $totalWords = $serial - 1;

        $this->command->info("🎉 Successfully inserted {$totalWords} words into database!");

        // Show difficulty distribution
        $this->showStatistics();
    }
    
    /**
     * Assign difficulty level based on word frequency rank
     */
    private function assignDifficulty(int $rank): string
    {
        // Most frequent 3000 words = Easy (everyday conversation)
        if ($rank <= 3000) {
            return 'easy';
        }
        
        // 3001-15000 = Medium (intermediate level)
        if ($rank <= 15000) {
            return 'medium';
        }
        
        // 15001-30000 = Hard (advanced vocabulary)
        return 'hard';
    }
    
    /**
     * Display statistics after seeding
     */
    private function showStatistics(): void
    {
        $this->command->info("\n📊 Database Statistics:");
        $this->command->table(
            ['Difficulty', 'Count', 'Percentage'],
            [
                [
                    'Easy (1-3000)',
                    DB::table('words')->where('difficulty_level', 'easy')->count(),
                    '10%'
                ],
                [
                    'Medium (3001-15000)',
                    DB::table('words')->where('difficulty_level', 'medium')->count(),
                    '40%'
                ],
                [
                    'Hard (15001-30000)',
                    DB::table('words')->where('difficulty_level', 'hard')->count(),
                    '50%'
                ],
                [
                    'TOTAL',
                    DB::table('words')->count(),
                    '100%'
                ]
            ]
        );
    }
}