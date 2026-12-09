<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('room_types', function (Blueprint $table): void {
            $table->decimal('rating_score', 3, 1)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('room_types')->where('rating_score', '>', 9.9)->exists()) {
            throw new RuntimeException('Cannot reduce rating score precision while a room rating is 10.0.');
        }

        Schema::table('room_types', function (Blueprint $table): void {
            $table->decimal('rating_score', 2, 1)->default(0)->change();
        });
    }
};
