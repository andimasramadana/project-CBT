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
        Schema::table('reservations', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('guest_id')->constrained()->nullOnDelete();
        });

        Schema::table('cafe_orders', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->after('reservation_id')->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cafe_orders', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });

        Schema::table('reservations', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
