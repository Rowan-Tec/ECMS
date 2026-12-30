<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learners', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('parent_profile_id')
                ->nullable()
                ->constrained('parent_profiles')
                ->nullOnDelete();

            $table->foreignId('grade_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('full_name', 200);
            $table->string('school_name', 200);

            $table->string('status', 30)->default('pending_payment');

            $table->timestamps();

            $table->index(['parent_profile_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learners');
    }
};