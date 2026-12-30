<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learners', function (Blueprint $table) {
            $table->foreignId('registration_application_id')
                ->nullable()
                ->constrained('registration_applications')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('learners', function (Blueprint $table) {
            $table->dropConstrainedForeignId(
                'registration_application_id'
            );
        });
    }
};