<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('subscriptions')) {
            Schema::create('subscriptions', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('business_id');
                $table->string('plan', 50)->default('umkm');
                $table->decimal('price', 15, 2);
                $table->date('start_date');
                $table->date('end_date');
                $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
                $table->string('payment_method', 50)->nullable();
                $table->string('payment_reference', 255)->nullable();
                $table->timestamps();
                
                $table->foreign('business_id')->references('id')->on('business')->onDelete('cascade');
                $table->index(['business_id', 'status']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
};
