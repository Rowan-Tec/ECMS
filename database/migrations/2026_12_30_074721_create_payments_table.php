<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('registration_application_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('payment_reference', 50)->unique();

            $table->string('gateway', 30)->default('payfast');

            $table->string('gateway_transaction_id', 100)
                ->nullable()
                ->unique();

            $table->decimal('amount', 10, 2);

            $table->string('currency', 3)->default('ZAR');

            $table->string('status', 30)->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->json('gateway_response')->nullable();

            $table->timestamps();

            $table->index(['gateway', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};