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
        DB::unprepared("
            ALTER TABLE rides
            ADD CONSTRAINT scheduled_time_not_past CHECK (scheduled_time > CURRENT_TIMESTAMP);
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("ALTER TABLE rides DROP CONSTRAINT scheduled_time_not_past;");
    }
};
