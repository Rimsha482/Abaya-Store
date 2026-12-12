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
            $table->string('color')->nullable()->after('fabric'); // fabric column ke baad add hoga
        });
    }

    public function down(): void
    {
        Schema::table('abayas', function (Blueprint $table) {
            $table->dropColumn('color'); // Rollback karne par delete ho jayega
        });
    }
};
