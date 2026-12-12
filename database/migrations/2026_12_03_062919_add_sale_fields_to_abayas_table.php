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
        Schema::table('abayas', function (Blueprint $table) {
            if (!Schema::hasColumn('abayas', 'sale_price')) {
                $table->decimal('sale_price', 10, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('abayas', 'is_featured')) {
                $table->boolean('is_featured')->default(false)->after('stock');
            }
            if (!Schema::hasColumn('abayas', 'badge')) {
                $table->string('badge')->nullable()->after('is_featured');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('abayas', function (Blueprint $table) {
            $cols = array_filter(['sale_price', 'is_featured', 'badge'], fn ($col) => Schema::hasColumn('abayas', $col));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
