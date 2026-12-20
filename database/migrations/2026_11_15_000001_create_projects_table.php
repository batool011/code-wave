<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('category', 30)->index();      // web | mobile | system
            $table->string('device', 20)->default('browser'); // browser | phone (mockup frame)
            $table->string('client')->nullable();
            $table->string('year', 10)->nullable();
            $table->string('image')->nullable();           // path relative to public/, e.g. images/projects/x.jpg
            $table->string('color_from', 20)->default('#1e5bff');
            $table->string('color_to', 20)->default('#00d4ff');
            $table->string('summary', 500);
            $table->text('description')->nullable();
            $table->json('tech')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
