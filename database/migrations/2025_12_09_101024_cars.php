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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            $table->string("name");
            $table->string("serial_number")->unique();
            $table->boolean("is_busy")->default(false);
            $table->unsignedBigInteger("category_id")->nullable();

            $table->unsignedBigInteger("driver_id");

            $table->foreign('driver_id')->references("id")->on("drivers");
            $table->foreign("category_id", "category_id_fk")->on("categories")->references("id");
            $table->index("category_id", "category_car_idx");
            $table->index("serial_number", "serial_number_idx");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
