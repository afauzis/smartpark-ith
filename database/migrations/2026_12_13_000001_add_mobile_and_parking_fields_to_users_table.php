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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('vehicle_plate', 24)->nullable()->after('role');
            $table->string('active_parking_slot', 16)->nullable()->after('vehicle_plate');
            $table->timestamp('active_parking_at')->nullable()->after('active_parking_slot');
            $table->json('parking_history')->nullable()->after('active_parking_at');
            $table->string('api_token_hash', 64)->nullable()->unique()->after('remember_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['api_token_hash']);
            $table->dropColumn([
                'vehicle_plate',
                'active_parking_slot',
                'active_parking_at',
                'parking_history',
                'api_token_hash',
            ]);
        });
    }
};
