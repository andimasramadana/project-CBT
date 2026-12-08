<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cafe_orders', function (Blueprint $table) {
            $table->string('gateway')->nullable()->after('payment_status');
            $table->string('gateway_transaction_id')->nullable()->after('gateway');
            $table->string('gateway_order_id')->nullable()->index()->after('gateway_transaction_id');
            $table->text('snap_token')->nullable()->after('gateway_order_id');
            $table->string('gateway_status')->nullable()->after('snap_token');
            $table->string('payment_type')->nullable()->after('gateway_status');
            $table->timestamp('expiry_date')->nullable()->after('payment_type');
            $table->timestamp('paid_at')->nullable()->after('expiry_date');
            $table->json('gateway_payload')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('cafe_orders', function (Blueprint $table) {
            $table->dropColumn([
                'gateway',
                'gateway_transaction_id',
                'gateway_order_id',
                'snap_token',
                'gateway_status',
                'payment_type',
                'expiry_date',
                'paid_at',
                'gateway_payload',
            ]);
        });
    }
};
