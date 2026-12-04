<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('full_name', 120);
            $table->string('initials', 10)->default('SAL');
            $table->string('headline', 255);
            $table->string('role_tags', 255);
            $table->text('bio');
            $table->string('education_summary', 180)->nullable();
            $table->string('avatar_path', 500)->nullable();
            $table->string('cv_path', 500)->nullable();
            $table->string('cv_original_name', 255)->nullable();
            $table->timestamp('cv_updated_at')->nullable();
            $table->string('email', 160);
            $table->string('github_url', 255)->nullable();
            $table->string('whatsapp_number', 40)->nullable();
            $table->boolean('is_available_for_roles')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
