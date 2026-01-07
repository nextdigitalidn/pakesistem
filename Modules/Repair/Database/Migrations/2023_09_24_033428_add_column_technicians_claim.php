<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnTechniciansClaim extends Migration
{
    public function up(): void
    {
        Schema::table('repair_job_sheets', function (Blueprint $table) {
            $table->integer('service_staff_claim')->after('service_staff')->nullable();
        });
    }
}
