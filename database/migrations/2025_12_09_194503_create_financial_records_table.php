<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('player_id')->nullable()->constrained()->nullOnDelete();

            $table->enum('type', ['income', 'expense']);
            $table->string('category')->nullable(); // mensalidade, material, campo...
            $table->decimal('amount', 10, 2);

            $table->date('due_date'); // Data de vencimento/competência
            $table->date('paid_date')->nullable(); // Se preenchido, está pago

            $table->string('payment_method')->nullable(); // pix, money
            $table->string('description')->nullable();
            $table->text('notes')->nullable();
            $table->string('attachment_path')->nullable();

            $table->timestamps();

            $table->index(['team_id', 'type']);
            $table->index(['team_id', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_records');
    }
};
