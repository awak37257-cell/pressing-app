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
        Schema::table('clotures_caisse', function (Blueprint $table) {
            $table->decimal('fonds_initial', 12, 0)->default(0)->after('date_cloture');
            $table->decimal('total_depenses_especes', 12, 0)->default(0)->after('total_especes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clotures_caisse', function (Blueprint $table) {
            $table->dropColumn(['fonds_initial', 'total_depenses_especes']);
        });
    }
};
