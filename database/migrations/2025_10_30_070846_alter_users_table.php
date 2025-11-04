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
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('client');
            }
            
            // Chỉ thêm cột 'balance' nếu nó chưa tồn tại
            if (!Schema::hasColumn('users', 'balance')) {
                $table->integer('balance');
            }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }

            // Chỉ xóa cột 'balance' nếu nó tồn tại
            if (Schema::hasColumn('users', 'balance')) {
                $table->dropColumn('balance');
            }
            });
    }
};
