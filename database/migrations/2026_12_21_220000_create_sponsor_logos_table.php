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
        Schema::create('sponsor_logos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image_url');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // Seed the sponsors that were previously hardcoded on the give-help
        // page, so switching it over to the DB doesn't blank the section.
        $sponsors = [
            'dcare.jpg' => "D'Care Foundation",
            'bigGirl.jpg' => 'Big Girl Interupted',
            'oxfordCollege.jpg' => 'Oxford College',
            'gas.jpg' => 'Gas Group',
            'black_women.jpg' => 'The Black Women Collective',
            'cop.jpg' => 'Dempsey Insurance & Financial Services',
            'eyeni.jpg' => 'Eyeni',
            'joseline.jpg' => 'Joseline Siles Makeup Artist',
            'verse.jpg' => 'Verse Thread',
            'zen.jpg' => 'ZenWellness Coaching',
            'chef_pike.jpeg' => 'Chef Pike Catering',
            'myrie.jpeg' => 'Myrie Beauty',
            'paradeyes.jpeg' => 'Paradeyes Optical',
            'primerica.png' => 'Primerica',
            'soulReaction.jpg' => 'Soul Reaction',
            'Goled-Photo.png' => "Gale D'Souza Photographic Touch",
            'toronto-met-uni.jpg' => 'Toronto Metropolitan University',
        ];

        $sortOrder = 0;
        foreach ($sponsors as $file => $name) {
            DB::table('sponsor_logos')->insert([
                'name' => $name,
                'image_url' => "/images/sponsors/{$file}",
                'sort_order' => $sortOrder++,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sponsor_logos');
    }
};
