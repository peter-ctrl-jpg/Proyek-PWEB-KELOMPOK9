
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_category_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('seat_code', 20);

            $table->string('row_name', 10)->nullable();
            $table->unsignedSmallInteger('seat_number')
                ->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique([
                'ticket_category_id',
                'seat_code'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
