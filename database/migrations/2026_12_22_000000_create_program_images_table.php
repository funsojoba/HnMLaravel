<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('program_images', function (Blueprint $table) {
            $table->id();
            $table->string('program')->index();
            $table->string('image_url');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed the photo galleries that were previously hardcoded in
        // PageController::programs(), so switching to the DB doesn't blank them.
        $galleries = [
            'hearts-home-relief-support' => ['/images/Relief/relief-2.jpeg', '/images/Relief/relief-1.jpeg', '/images/Relief/relief-4.jpeg'],
            'heart-and-home-closet' => ['/images/Relief/relief-4.jpeg', '/images/Relief/relief-1.jpeg'],
            'reflect-renew-workshops' => ['/images/Workshop/Workshop-2.jpg', '/images/Workshop/Workshop-3.jpg', '/images/Workshop/Workshop-4.jpg'],
            'coaching-mentorship-program' => ['/images/Coaching/Coaching-and-Mentorship-2.jpg', '/images/Coaching/Coaching-and-Mentorship-3.jpg', '/images/Coaching/Coaching-and-Mentorship-4.jpg'],
            'hearts-brunch-series' => ['/images/Brunch/Brunch-6.jpg', '/images/Brunch/Brunch-7.jpg', '/images/Brunch/Brunch-4.jpg'],
        ];

        $now = now();
        foreach ($galleries as $slug => $images) {
            foreach ($images as $i => $url) {
                DB::table('program_images')->insert([
                    'program' => $slug,
                    'image_url' => $url,
                    'sort_order' => $i,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_images');
    }
};
