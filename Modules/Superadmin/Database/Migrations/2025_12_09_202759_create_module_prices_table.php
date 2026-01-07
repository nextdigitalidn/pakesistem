<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('module_prices')) {
            Schema::create('module_prices', function (Blueprint $table) {
                $table->increments('id');
                $table->string('module_name', 100)->unique()->comment('Nama modul (Accounting, Repair, dll)');
                $table->string('module_display_name')->comment('Nama tampilan modul');
                $table->text('description')->nullable()->comment('Deskripsi modul');
                $table->decimal('price', 22, 4)->default(0)->comment('Harga modul per bulan');
                $table->enum('interval', ['days', 'months', 'years'])->default('months')->comment('Interval pembayaran');
                $table->integer('interval_count')->default(1)->comment('Jumlah interval');
                $table->boolean('is_active')->default(1)->comment('Apakah modul aktif untuk dijual');
                $table->boolean('is_one_time')->default(0)->comment('Apakah pembayaran sekali atau berlangganan');
                $table->integer('sort_order')->default(0)->comment('Urutan tampilan');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('module_prices');
    }
};
