<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First add the user_id column
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('status');
            $table->foreign('user_id')->references('id')->on('user')->onDelete('set null');
        });

        // Then update existing data
        try {
            // Update orders dengan user_id berdasarkan nama_customer
            DB::statement('
                UPDATE orders o
                JOIN user u ON o.nama_customer = u.name
                SET o.user_id = u.id
                WHERE o.user_id IS NULL
            ');

            // Set default value untuk data yang tidak memiliki user_id
            $defaultUserId = DB::table('user')->first()->id;
            if ($defaultUserId) {
                DB::table('orders')
                    ->whereNull('user_id')
                    ->update(['user_id' => $defaultUserId]);
            }

        } catch (\Exception $e) {
            // Log error jika terjadi masalah saat update data
            Log::error('Error updating orders user_id: ' . $e->getMessage());
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
