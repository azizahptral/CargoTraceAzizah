<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dateTime('estimated_arrival')->nullable()->after('expected_arrival');
            $table->string('eta_change_reason')->nullable()->after('estimated_arrival');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['estimated_arrival', 'eta_change_reason']);
        });
    }
};
