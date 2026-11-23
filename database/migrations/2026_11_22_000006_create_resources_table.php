<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 140);
            $table->string('subject', 60)->index();
            $table->string('summary', 280);
            $table->longText('content')->nullable();
            $table->string('file_path')->nullable();
            $table->string('external_url', 2048)->nullable();
            $table->string('file_type', 24)->default('guia');
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->index(['is_published', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
