<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        $rows = [
            // Impact page — previously hardcoded in resources/views/pages/impact.blade.php
            ['page' => 'impact', 'quote' => 'I left feeling lighter, more grounded, and encouraged to keep choosing myself too.', 'name' => 'C. F.', 'role' => 'Kinship Caregiver', 'rating' => 5, 'sort_order' => 0],
            ['page' => 'impact', 'quote' => "They relieved my stress!!! I don't have enough words.", 'name' => 'Judith', 'role' => 'Foster Parent', 'rating' => 5, 'sort_order' => 1],
            ['page' => 'impact', 'quote' => "Hearts and Mind is God's gift to foster parents.", 'name' => 'June James', 'role' => 'Foster Parent', 'rating' => 5, 'sort_order' => 2],

            // Volunteer page — previously hardcoded in resources/views/pages/volunteer.blade.php
            ['page' => 'volunteer', 'quote' => 'My placement at Hearts and Mind was a deeply meaningful experience. I was welcomed with kindness and respect, even from a distance, and I felt that my contributions truly mattered.', 'name' => 'Ornella Kabeyene', 'role' => null, 'rating' => null, 'sort_order' => 0],
            ['page' => 'volunteer', 'quote' => 'Heart & Mind is a truly caring and supportive organization. They are professional, compassionate, and genuinely dedicated to making a positive difference in the lives of individuals and families they serve. It was a meaningful and rewarding experience.', 'name' => 'Tameko Barry', 'role' => null, 'rating' => null, 'sort_order' => 1],
            ['page' => 'volunteer', 'quote' => 'Glad to be one of you guys. Thank you Abigail for teaching us how to become a real good CDSW.', 'name' => 'Sean Hamad', 'role' => null, 'rating' => null, 'sort_order' => 2],
            ['page' => 'volunteer', 'quote' => 'As a volunteer in my heart I thank both Abigail and Chennell for their kind patience… Helpful to solve problems, not leaving you feel alone.', 'name' => 'Wahid Kodsy', 'role' => null, 'rating' => null, 'sort_order' => 3],

            // Per-program reviews — previously hardcoded in PageController::programs()
            ['page' => 'program:hearts-home-relief-support', 'quote' => "You have no idea how grateful, thankful, appreciative I am… I don't have enough words!!!! They relieved my stress!!! Please extend my gratitude.", 'name' => 'Judith', 'role' => 'Foster Parent', 'rating' => null, 'sort_order' => 0],
            ['page' => 'program:reflect-renew-workshops', 'quote' => 'These spaces gave me permission to pause, breathe, and reflect without pressure. What stood out most was the no judgment energy. I could show up exactly as I am and still feel supported. I left feeling lighter, more grounded, and encouraged to keep choosing myself too.', 'name' => 'C. F.', 'role' => 'Kinship Caregiver', 'rating' => null, 'sort_order' => 0],
        ];

        foreach ($rows as $row) {
            DB::table('testimonials')->insert($row + ['created_at' => $now, 'updated_at' => $now]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('testimonials')->whereIn('page', [
            'impact',
            'volunteer',
            'program:hearts-home-relief-support',
            'program:reflect-renew-workshops',
        ])->delete();
    }
};
