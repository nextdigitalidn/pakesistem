<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSoftDeletesShift extends Migration
{
    public function up(): void
    {
        Schema::table('essentials_shifts', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
}
