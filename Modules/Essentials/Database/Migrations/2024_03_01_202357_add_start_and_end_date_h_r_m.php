<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStartAndEndDateHRM extends Migration
{
    public function up(): void
    {
        Schema::table('essentials_shifts', function (Blueprint $table) {
            $table->date('start_date')->after('business_id')->nullable();
            $table->date('end_date')->after('start_date')->nullable();
        });
    }
}
