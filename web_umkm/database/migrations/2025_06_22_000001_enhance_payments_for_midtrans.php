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
        Schema::table('payments', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('payments', 'payment_gateway')) {
                $table->string('payment_gateway')->default('manual')->after('verified_by'); // 'midtrans' or 'manual'
            }
            if (!Schema::hasColumn('payments', 'midtrans_order_id')) {
                $table->string('midtrans_order_id')->nullable()->after('payment_gateway'); // Midtrans order ID
            }
            if (!Schema::hasColumn('payments', 'fraud_status')) {
                $table->string('fraud_status')->nullable()->after('midtrans_order_id'); // Fraud status from Midtrans
            }
            if (!Schema::hasColumn('payments', 'midtrans_response')) {
                $table->json('midtrans_response')->nullable()->after('fraud_status'); // Full Midtrans response
            }
            if (!Schema::hasColumn('payments', 'midtrans_paid_at')) {
                $table->timestamp('midtrans_paid_at')->nullable()->after('midtrans_response'); // When paid via Midtrans
            }
            if (!Schema::hasColumn('payments', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at'); // Admin who verified the payment
                $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Drop foreign key first
            if (Schema::hasColumn('payments', 'verified_by')) {
                $table->dropForeign(['verified_by']);
            }
            
            // Drop columns if they exist
            $columnsToCheck = [
                'payment_gateway',
                'midtrans_order_id', 
                'fraud_status',
                'midtrans_response',
                'midtrans_paid_at',
                'verified_by'
            ];
            
            foreach ($columnsToCheck as $column) {
                if (Schema::hasColumn('payments', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
