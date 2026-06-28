<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 200)->unique();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('tramos', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('label', 50);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('tramos');
        Schema::dropIfExists('services');
        Schema::dropIfExists('locations');
    }
};
