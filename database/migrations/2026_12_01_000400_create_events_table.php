<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('faculty_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('demo_key', 40)->nullable()->unique();
            $table->string('title');
            $table->string('organizer');
            $table->text('description');
            $table->string('poster_path')->nullable();
            $table->dateTime('start_at')->index();
            $table->dateTime('end_at')->nullable();
            $table->string('date_label', 60)->default('Tanggal event');
            $table->json('sessions')->nullable();
            $table->text('schedule_note')->nullable();
            $table->string('format', 20);
            $table->string('location')->nullable();
            $table->string('platform')->nullable();
            $table->string('meeting_url', 2048)->nullable();
            $table->string('fee_type', 20);
            $table->unsignedBigInteger('price_amount')->default(0);
            $table->string('audience');
            $table->boolean('requires_registration')->default(false);
            $table->date('registration_deadline')->nullable();
            $table->string('registration_url', 2048)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->dateTime('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
