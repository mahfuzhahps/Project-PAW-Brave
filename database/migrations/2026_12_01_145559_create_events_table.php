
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

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->foreignId('faculty_id')
                ->constrained('faculties')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title', 255);
            $table->text('description');
            $table->string('poster_path', 255);
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();

            $table->string('format', 20);
            $table->string('location', 255)->nullable();
            $table->string('platform', 255)->nullable();
            $table->string('meeting_url', 255)->nullable();

            $table->string('fee_type', 20);
            $table->bigInteger('price_amount')->nullable();
            $table->string('registration_url', 255)->nullable();

            $table->string('status', 20)->default('pending');
            $table->dateTime('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->string('organizer_name', 255);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};