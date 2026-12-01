<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbl_product', function (Blueprint $table) {
            $table->unsignedTinyInteger('discount_percent')->default(0)->after('status'); // 0-100
            $table->timestamp('discount_expires_at')->nullable()->after('discount_percent');
        });
    }

    public function down(): void
    {
        Schema::table('tbl_product', function (Blueprint $table) {
            $table->dropColumn(['discount_percent', 'discount_expires_at']);
        });
    }
};
