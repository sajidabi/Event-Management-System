<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->string('service_name', 150);
            $table->string('category', 100);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('service_image')->nullable();
            $table->enum('status', ['active', 'inactive'])
                  ->default('active');
            $table->timestamps();

            $table->foreign('vendor_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_services');
    }
};
