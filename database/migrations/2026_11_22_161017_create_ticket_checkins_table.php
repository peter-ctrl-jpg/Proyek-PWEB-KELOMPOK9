
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_checkins', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('event_day_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('checked_in_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('checked_in_at');

            $table->timestamps();

            // Satu tiket hanya boleh check-in
            // satu kali pada masing-masing hari.
            $table->unique([
                'ticket_id',
                'event_day_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_checkins');
    }
};
