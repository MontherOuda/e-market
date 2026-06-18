<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            DELETE w FROM wishlists w
            INNER JOIN (
                SELECT * FROM (
                    SELECT MIN(id) AS keep_id, user_id, product_id
                    FROM wishlists
                    WHERE user_id IS NOT NULL AND product_id IS NOT NULL
                    GROUP BY user_id, product_id
                    HAVING COUNT(*) > 1
                ) duplicate_wishlists
            ) duplicates ON w.user_id = duplicates.user_id
                AND w.product_id = duplicates.product_id
                AND w.id <> duplicates.keep_id
        ");

        DB::statement("
            UPDATE carts c
            INNER JOIN (
                SELECT * FROM (
                    SELECT MIN(id) AS keep_id, cookie_id, product_id, SUM(quantity) AS total_quantity
                    FROM carts
                    WHERE cookie_id IS NOT NULL
                    GROUP BY cookie_id, product_id
                    HAVING COUNT(*) > 1
                ) duplicate_carts
            ) duplicates ON c.id = duplicates.keep_id
            SET c.quantity = duplicates.total_quantity
        ");

        DB::statement("
            DELETE c FROM carts c
            INNER JOIN (
                SELECT * FROM (
                    SELECT MIN(id) AS keep_id, cookie_id, product_id
                    FROM carts
                    WHERE cookie_id IS NOT NULL
                    GROUP BY cookie_id, product_id
                    HAVING COUNT(*) > 1
                ) duplicate_carts
            ) duplicates ON c.cookie_id = duplicates.cookie_id
                AND c.product_id = duplicates.product_id
                AND c.id <> duplicates.keep_id
        ");

        Schema::table('wishlists', function (Blueprint $table) {
            $table->unique(['user_id', 'product_id'], 'wishlists_user_product_unique');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->unique(['cookie_id', 'product_id'], 'carts_cookie_product_unique');
        });
    }

    public function down(): void
    {
        Schema::table('wishlists', function (Blueprint $table) {
            $table->dropUnique('wishlists_user_product_unique');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropUnique('carts_cookie_product_unique');
        });
    }
};
