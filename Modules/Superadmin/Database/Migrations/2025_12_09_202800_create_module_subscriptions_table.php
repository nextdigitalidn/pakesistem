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
        if (!Schema::hasTable('module_subscriptions')) {
            Schema::create('module_subscriptions', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('business_id')->unsigned();
                $table->foreign('business_id')->references('id')->on('business')->onDelete('cascade');
                $table->string('module_name', 100)->comment('Nama modul yang dibeli');
                $table->date('start_date')->nullable()->comment('Tanggal mulai berlangganan');
                $table->date('end_date')->nullable()->comment('Tanggal berakhir berlangganan');
                $table->decimal('price', 22, 4)->comment('Harga yang dibayar');
                $table->enum('interval', ['days', 'months', 'years'])->default('months')->comment('Interval pembayaran');
                $table->integer('interval_count')->default(1)->comment('Jumlah interval');
                $table->string('paid_via')->nullable()->comment('Metode pembayaran');
                $table->string('payment_transaction_id')->nullable()->comment('ID transaksi pembayaran');
                $table->enum('status', ['approved', 'waiting', 'declined', 'expired'])->default('waiting')->comment('Status berlangganan');
                $table->integer('created_id')->unsigned()->nullable()->comment('ID user yang membuat');
                $table->timestamps();
                $table->softDeletes();
                
                $table->index(['business_id', 'module_name']);
                $table->index(['status', 'end_date']);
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
        Schema::dropIfExists('module_subscriptions');
    }
};
