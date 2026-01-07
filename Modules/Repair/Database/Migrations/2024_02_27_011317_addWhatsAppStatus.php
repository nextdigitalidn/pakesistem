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
        Schema::table('repair_job_sheets', function (Blueprint $table) {
            if (!Schema::hasColumn('repair_job_sheets', 'is_send_notification')) {
                if (Schema::hasColumn('repair_job_sheets', 'is_transfered')) {
                    $table->integer('is_send_notification')->after('is_transfered')
                        ->default(3)
                        ->nullable();
                } else {
                    $table->integer('is_send_notification')
                        ->default(3)
                        ->nullable();
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
