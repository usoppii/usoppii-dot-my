<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. The one CV row starts with placeholders, filled in from the admin panel.
     */
    public function up(): void
    {
        Schema::create('cvs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->string('location')->nullable();
            $table->string('summary', 300);
            $table->json('links');
            $table->json('experience');
            $table->json('skills');
            $table->json('education');
            $table->timestamps();
        });

        DB::table('cvs')->insert([
            'name' => 'TODO: your name',
            'title' => 'TODO: job title',
            'location' => 'TODO: city, country',
            'summary' => 'TODO: one or two sentences on what you do and the role you want.',
            'links' => json_encode([
                ['label' => 'Email', 'text' => 'TODO: email address', 'url' => null],
                ['label' => 'GitHub', 'text' => 'TODO: GitHub username', 'url' => null],
                ['label' => 'LinkedIn', 'text' => 'TODO: LinkedIn username', 'url' => null],
            ]),
            'experience' => json_encode([
                [
                    'role' => 'TODO: role',
                    'company' => 'TODO: company',
                    'start' => 'TODO: start',
                    'end' => 'TODO: end',
                    'highlights' => ['TODO: something you built or improved, with the result'],
                ],
            ]),
            'skills' => json_encode([
                ['group' => 'TODO: skill group', 'items' => ['TODO: skill', 'TODO: skill']],
            ]),
            'education' => json_encode([
                [
                    'qualification' => 'TODO: qualification',
                    'school' => 'TODO: school',
                    'start' => 'TODO: start',
                    'end' => 'TODO: end',
                ],
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cvs');
    }
};
