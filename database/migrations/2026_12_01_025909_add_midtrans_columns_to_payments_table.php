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
        Schema::table('payments', function (Blueprint $table): void {
            if (! Schema::hasColumn('payments', 'gateway')) {
                $table->string('gateway')->default('manual');
            }

            if (! Schema::hasColumn('payments', 'gateway_transaction_id')) {
                $table->string('gateway_transaction_id')->nullable()->index();
            }

            if (! Schema::hasColumn('payments', 'gateway_order_id')) {
                $table->string('gateway_order_id')->nullable()->index();
            }

            if (! Schema::hasColumn('payments', 'snap_token')) {
                $table->text('snap_token')->nullable();
            }

            if (! Schema::hasColumn('payments', 'gateway_status')) {
                $table->string('gateway_status')->nullable();
            }

            if (! Schema::hasColumn('payments', 'payment_type')) {
                $table->string('payment_type')->nullable();
            }

            if (! Schema::hasColumn('payments', 'expiry_date')) {
                $table->timestamp('expiry_date')->nullable();
            }

            if (! Schema::hasColumn('payments', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }

            if (! Schema::hasColumn('payments', 'gateway_payload')) {
                $table->json('gateway_payload')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table): void {
            $columns = array_values(array_filter([
                'gateway',
                'gateway_transaction_id',
                'gateway_order_id',
                'snap_token',
                'gateway_status',
                'payment_type',
                'expiry_date',
                'paid_at',
                'gateway_payload',
            ], fn (string $column): bool => Schema::hasColumn('payments', $column)));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
