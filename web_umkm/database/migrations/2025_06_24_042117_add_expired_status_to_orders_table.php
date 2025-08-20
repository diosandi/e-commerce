<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add 'expired' to the status enum
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','completed','diproses','dikirim','sudah_tiba','siap_diambil','sudah_diambil','canceled','expired') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove 'expired' from the status enum
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','completed','diproses','dikirim','sudah_tiba','siap_diambil','sudah_diambil','canceled') NOT NULL DEFAULT 'pending'");
    }
};
