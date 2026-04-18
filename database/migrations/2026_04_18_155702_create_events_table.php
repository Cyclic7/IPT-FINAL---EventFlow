<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('location');
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->unsignedInteger('max_capacity');
            $table->enum('status', ['draft', 'published', 'cancelled'])->default('draft');
            $table->foreignId('organizer_id')->constrained('users')->onDelete('cascade');
            $table->string('cover_image')->nullable();
            $table->foreignId('event_category_id')->nullable()->constrained('event_categories')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
