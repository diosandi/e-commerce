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
            // Drop foreign key constraint for verified_by only (payment_method_id already dropped)
            $table->dropForeign(['verified_by']);
        });

        Schema::table('payments', function (Blueprint $table) {
            // Remove manual payment related columns
            $table->dropColumn([
                'payment_method_id',
                'account_name',
                'account_number',
                'amount_paid',
                'payment_date',
                'payment_notes',
                'proof_image',
                'verified_at',
                'verified_by'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Add back manual payment columns
            $table->foreignId('payment_method_id')->nullable()->after('order_id')->constrained('payment_methods');
            $table->string('account_name')->nullable()->after('bank_name');
            $table->string('account_number')->nullable()->after('account_name');
            $table->decimal('amount_paid', 12, 2)->nullable()->after('account_number');
            $table->timestamp('payment_date')->nullable()->after('amount_paid');
            $table->text('payment_notes')->nullable()->after('payment_date');
            $table->string('proof_image')->nullable()->after('payment_notes');
            $table->timestamp('verified_at')->nullable()->after('midtrans_paid_at');
            $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
            
            // Add foreign key for verified_by
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });
    }
};
