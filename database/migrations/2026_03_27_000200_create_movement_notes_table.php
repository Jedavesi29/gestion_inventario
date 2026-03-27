<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('movement_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->enum('type', ['PAGO', 'CREDITO']);
            $table->decimal('amount', 12, 2);
            $table->date('movement_date');
            $table->string('description', 255);
            $table->timestamps();

            $table->index(['client_id', 'movement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movement_notes');
    }
};
