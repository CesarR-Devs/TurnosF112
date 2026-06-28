<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->foreignId('location_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('tramo_id')->nullable()->constrained()->nullOnDelete();
            $table->time('departure_time')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->unsignedSmallInteger('total_minutes')->default(0);
            $table->unsignedSmallInteger('extra_minutes')->default(0);
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->string('vehicle_raw', 100)->nullable();
            $table->unsignedBigInteger('tes_id')->nullable();
            $table->string('tes_raw', 150)->nullable();
            $table->unsignedBigInteger('due_id')->nullable();
            $table->string('due_raw', 150)->nullable();
            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->string('doctor_raw', 150)->nullable();
            $table->string('billed', 200)->nullable();
            $table->char('repeat_group_id', 36)->nullable();
            $table->timestamps();
            $table->foreign('vehicle_id')->references('id')->on('resources')->nullOnDelete();
            $table->foreign('tes_id')->references('id')->on('resources')->nullOnDelete();
            $table->foreign('due_id')->references('id')->on('resources')->nullOnDelete();
            $table->foreign('doctor_id')->references('id')->on('resources')->nullOnDelete();
            $table->index('date');
            $table->index('location_id');
            $table->index('repeat_group_id');
        });
    }
    public function down(): void { Schema::dropIfExists('shifts'); }
};
