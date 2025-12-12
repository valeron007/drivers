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
            CREATE OR REPLACE FUNCTION update_car()
            RETURNS TRIGGER AS $$
            BEGIN
                UPDATE cars
                SET is_busy = true
                WHERE id = NEW.car_id;
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;

            CREATE TRIGGER rides_insert_trigger
            AFTER INSERT ON rides
            FOR EACH ROW
            EXECUTE FUNCTION update_car();"
        );

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared("DROP TRIGGER IF EXISTS rides_insert_trigger ON rides;");
    }
};
