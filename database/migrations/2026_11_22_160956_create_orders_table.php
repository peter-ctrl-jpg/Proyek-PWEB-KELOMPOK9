
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('order_code')->unique();

            $table->unsignedBigInteger('total_amount');

            // pending, paid, expired, cancelled
            $table->string('status', 20)
                ->default('pending');

            $table->string('payment_method')->nullable();

            $table->string('midtrans_order_id')
                ->nullable()
                ->unique();

            $table->string('snap_token')
                ->nullable();

            $table->string('payment_status')
                ->nullable();

            $table->string('buyer_name');
            $table->string('buyer_email');
            $table->string('buyer_phone', 20);

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
