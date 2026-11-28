<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_km');
            $table->string('slug')->unique();
            $table->string('department', 50);
            $table->string('location_en');
            $table->string('location_km');
            $table->string('type', 30);
            $table->text('description_en');
            $table->text('description_km');
            $table->text('responsibilities_en');
            $table->text('responsibilities_km');
            $table->text('requirements_en');
            $table->text('requirements_km');
            $table->timestamps();

            $table->index('department');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_openings');
    }
};