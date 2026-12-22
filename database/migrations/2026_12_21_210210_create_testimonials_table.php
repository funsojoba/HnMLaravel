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
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('page')->index();
            $table->text('quote');
            $table->string('name');
            $table->string('role')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed the one testimonial that was previously hardcoded on the
        // homepage, so switching it over to the DB doesn't blank the section.
        DB::table('testimonials')->insert([
            'page' => 'home',
            'quote' => "Hearts and Mind is God's gift to foster parents.",
            'name' => 'June James',
            'role' => 'Foster Parent',
            'rating' => 5,
            'sort_order' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
