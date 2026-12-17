
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Jika tabel sudah ada, jangan buat ulang.
        if (!Schema::hasTable('reviews')) {
            Schema::create('reviews', function (Blueprint $table) {
                $table->id();

                $table->foreignId('booking_id')
                    ->constrained('bookings')
                    ->cascadeOnDelete();

                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();

                $table->string('property_name');
                $table->unsignedTinyInteger('rating');
                $table->text('review');

                $table->timestamps();

                $table->unique('booking_id', 'unique_booking_review');
            });

            DB::statement(
                'ALTER TABLE reviews ADD CONSTRAINT rating_check CHECK (rating BETWEEN 1 AND 5)'
            );
        }
    }

    public function down(): void
    {
    
    }
};
