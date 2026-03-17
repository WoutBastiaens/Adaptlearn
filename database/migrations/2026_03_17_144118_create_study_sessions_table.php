<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('title');
            $table->longText('source_text');

            $table->string('explanation_level')->default('normal'); // simple, normal, detailed

            $table->longText('summary')->nullable();
            $table->json('key_concepts')->nullable();
            $table->json('practice_questions')->nullable();
            $table->json('multiple_choice_questions')->nullable();
            $table->json('study_plan')->nullable();

            $table->string('status')->default('draft'); // draft, generated, completed

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_sessions');
    }
};
