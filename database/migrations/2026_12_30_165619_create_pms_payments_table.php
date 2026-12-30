<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pms_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('statement_id')
                ->constrained('pms_statements')
                ->restrictOnDelete();

            $table->decimal('amount_paid', 12, 2);

            $table->dateTime('payment_date');

            $table->string('payment_method')->nullable();

            $table->string('mpesa_code')->nullable()->index();

            $table->foreignId('received_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pms_payments');
    }
};
