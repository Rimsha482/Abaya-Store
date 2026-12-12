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
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'abaya_id')) {
                $table->foreignId('abaya_id')->nullable()->after('id')->constrained('abayas')->nullOnDelete();
            }
            if (!Schema::hasColumn('orders', 'size')) {
                $table->string('size')->nullable()->after('abaya_id');
            }
            if (Schema::hasColumn('orders', 'city')) {
                $table->string('city')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'abaya_id')) {
                $table->dropForeign(['abaya_id']);
                $table->dropColumn('abaya_id');
            }
            if (Schema::hasColumn('orders', 'size')) {
                $table->dropColumn('size');
            }
        });
    }
};
