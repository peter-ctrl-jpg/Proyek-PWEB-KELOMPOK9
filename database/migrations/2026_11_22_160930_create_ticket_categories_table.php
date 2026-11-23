
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_categories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('event_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('event_day_id')
                ->nullable()
                ->constrained('event_days')
                ->nullOnDelete();

            $table->string('name');

            // single_day atau all_days
            $table->string('access_scope', 20)
                ->default('single_day');

            // standing atau seated
            $table->string('zone_type', 20);

            $table->unsignedInteger('price');
            $table->unsignedInteger('quota');

            $table->unsignedInteger('sold_count')
                ->default(0);

            $table->text('description')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['event_id', 'access_scope']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_categories');
    }
};
