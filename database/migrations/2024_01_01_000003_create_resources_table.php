<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['vehicle','tes','due','doctor']);
            $table->string('name', 150);
            $table->char('color_hex', 7)->default('#6B7280');
            $table->string('full_name', 200)->nullable();
            $table->string('dni', 20)->nullable();
            $table->string('college_num', 50)->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->index(['type','active']);
        });
    }
    public function down(): void { Schema::dropIfExists('resources'); }
};
