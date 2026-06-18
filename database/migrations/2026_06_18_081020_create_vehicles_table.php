<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('vehicles', function (Blueprint $table) {
    $table->id();
    $table->string('chassis_number')->unique();
    $table->string('manufacture_company');
    $table->integer('manufacture_year');
    $table->decimal('price', 12, 2);
    $table->string('model_name');

    $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('set null');
    $table->string('plate_number')->nullable()->unique();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
