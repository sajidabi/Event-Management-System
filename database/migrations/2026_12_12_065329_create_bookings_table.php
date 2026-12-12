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

            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('vendor_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('package_id')->nullable();

            $table->string('event_name', 150);
            $table->string('event_type', 100);
            $table->date('event_date');
            $table->time('event_time')->nullable();
            $table->string('event_location', 255);
            $table->unsignedInteger('guest_count')->nullable();
            $table->text('message')->nullable();

            $table->enum('status', [
                'pending',
                'accepted',
                'rejected',
                'completed',
                'cancelled'
            ])->default('pending');

            $table->timestamps();

            $table->foreign('customer_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('vendor_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->foreign('service_id')
                  ->references('id')
                  ->on('vendor_services')
                  ->onDelete('cascade');

            $table->foreign('package_id')
                  ->references('id')
                  ->on('vendor_packages')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
