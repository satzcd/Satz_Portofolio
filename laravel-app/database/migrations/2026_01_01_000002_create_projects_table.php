<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 160);
            $table->string('slug', 180)->unique();
            $table->string('kicker', 160)->nullable();
            $table->string('category', 80)->index();
            $table->text('summary');
            $table->longText('description')->nullable();
            $table->json('highlights')->nullable();
            $table->string('architecture_flow', 500)->nullable();
            $table->string('mockup_type', 40)->nullable();
            $table->string('github_url', 255)->nullable();
            $table->string('live_demo_url', 255)->nullable();
            $table->string('thumbnail_path', 500)->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
