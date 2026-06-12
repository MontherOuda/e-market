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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('image_pos_x')->default(50)->after('image');
            $table->unsignedTinyInteger('image_pos_y')->default(50)->after('image_pos_x');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedTinyInteger('image_pos_x')->default(50)->after('image');
            $table->unsignedTinyInteger('image_pos_y')->default(50)->after('image_pos_x');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['image_pos_x', 'image_pos_y']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['image_pos_x', 'image_pos_y']);
        });
    }
};
