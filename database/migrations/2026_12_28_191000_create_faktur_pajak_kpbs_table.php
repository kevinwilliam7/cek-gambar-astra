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
        Schema::create('faktur_pajak_kpbs', function (Blueprint $table) {
            $table->id();
            $table->string('group_dealer')->nullable();
            $table->string('region')->nullable();
            $table->string('dealer')->nullable();
            $table->string('kode_main_dealer', 20)->nullable();
            $table->string('kode_ahass', 20)->nullable();
            $table->string('divisi', 20)->nullable();
            $table->string('tipe_unit', 50)->nullable();
            $table->string('no_mesin')->nullable();
            $table->smallInteger('tahun')->nullable();
            $table->date('tgl_servis')->nullable();
            $table->string('billing_doc')->nullable();
            $table->date('tgl_billing')->nullable();
            $table->string('billing_document')->nullable();
            $table->string('assignment')->nullable();
            $table->string('reference')->nullable();
            $table->decimal('dpp', 15, 2)->nullable();
            $table->decimal('ppn', 15, 2)->nullable();
            $table->string('no_skpb')->nullable();
            $table->date('tgl_skpb')->nullable();
            $table->string('no_ttpk')->nullable();
            $table->date('tgl_ttpk')->nullable();
            $table->date('clearing_ar')->nullable();
            $table->string('no_pelanggan', 50)->nullable();
            $table->string('nama_pelanggan')->nullable();
            $table->string('sales_document')->nullable();
            $table->date('tgl_faktur')->nullable();
            $table->string('no_faktur_djp')->nullable();
            $table->string('no_faktur_sap')->nullable();
            $table->decimal('harga_material', 15, 2)->nullable();
            $table->decimal('harga_jasa', 15, 2)->nullable();
            $table->decimal('harga_pokok', 15, 2)->nullable();
            $table->decimal('ppn_pokok', 15, 2)->nullable()->comment('Kolom PPN kedua setelah Harga Pokok');
            $table->decimal('harga_pokok_ppn', 15, 2)->nullable();
            $table->decimal('pph', 15, 2)->nullable();
            $table->decimal('total_yang_akan_dibayar', 15, 2)->nullable();
            $table->string('status_kpb')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('kode_ahass');
            $table->index('no_mesin');
            $table->index('no_skpb');
            $table->index('no_ttpk');
            $table->index('billing_doc');
            $table->index('status_kpb');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faktur_pajak_kpbs');
    }
};
