<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('sales_channel')->default('online')->after('order_type');
            $table->string('refund_status')->nullable()->after('payment_status');
            $table->decimal('refund_amount', 10, 2)->nullable()->after('refund_status');
            $table->text('refund_reason')->nullable()->after('refund_amount');
            $table->timestamp('refunded_at')->nullable()->after('refund_reason');
            $table->unsignedBigInteger('register_session_id')->nullable()->after('refunded_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'sales_channel',
                'refund_status',
                'refund_amount',
                'refund_reason',
                'refunded_at',
                'register_session_id',
            ]);
        });
    }
};
