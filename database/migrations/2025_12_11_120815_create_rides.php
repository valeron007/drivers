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
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->boolean("completed")->default(false);
            $table->unsignedBigInteger("employee_id");
            $table->unsignedBigInteger("car_id");
            $table->index("employee_id", "employees_ride_idx");
            $table->index("car_id", "car_ride_idx");
            $table->foreign('car_id')->references("id")->on("cars");
            $table->foreign('employee_id')->references("id")->on("employees");
            $table->dateTime("scheduled_time");
            $table->unique(['employee_id', 'scheduled_time']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};
