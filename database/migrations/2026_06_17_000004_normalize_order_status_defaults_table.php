<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM('Failed', 'Pending', 'Processing', 'Delivering', 'Completed') NOT NULL DEFAULT 'Pending'");
        DB::statement("ALTER TABLE orders MODIFY payment_status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM('Failed', 'Pending', 'Processing', 'Delivering', 'Completed') NOT NULL");
        DB::statement("ALTER TABLE orders MODIFY payment_status ENUM('pending', 'paid', 'failed') NOT NULL");
    }
};
