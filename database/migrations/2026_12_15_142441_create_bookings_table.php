
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Akun penyewa yang melakukan booking
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Informasi kos
            $table->string('property_name');
            $table->string('property_location');

            // Informasi kamar
            $table->string('room_name');
            $table->unsignedBigInteger('monthly_price');

            // Informasi penyewaan
            $table->date('start_date');
            $table->unsignedInteger('duration');
            $table->unsignedBigInteger('total_price');

            // Status booking
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled'
            ])->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
