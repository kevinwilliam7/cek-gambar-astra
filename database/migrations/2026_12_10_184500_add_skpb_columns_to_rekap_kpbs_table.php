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
        Schema::table('rekap_kpbs', function (Blueprint $table) {
            $table->string('no_skpb')->nullable()->after('claim_letter');
            $table->string('jenis_kpb')->nullable()->after('no_skpb');
            $table->text('url')->nullable()->after('jenis_kpb');

            $table->index(['engine', 'service_id'], 'rekap_kpbs_engine_service_id_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekap_kpbs', function (Blueprint $table) {
            $table->dropIndex('rekap_kpbs_engine_service_id_index');
            $table->dropColumn(['no_skpb', 'jenis_kpb', 'url']);
        });
    }
};
