
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('ticket_category_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('event_day_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('seat_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->string('ticket_code')->unique();

            // Token acak rahasia untuk QR Code
            $table->string('qr_token', 64)->unique();

            // reserved, valid, cancelled
            $table->string('status', 20)
                ->default('reserved');

            $table->timestamp('reserved_until')->nullable();

            $table->timestamps();

            $table->index(['seat_id', 'status']);
            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
