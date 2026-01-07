<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddMoreFieldsInTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Check if columns exist before adding
        if (!Schema::hasColumn('transactions', 'pjt_project_id')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->unsignedInteger('pjt_project_id')
                    ->nullable()
                    ->after('pay_term_type');
            });
        }

        // Check if foreign key exists before adding
        $foreignKeys = DB::select(
            "SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'transactions' 
            AND COLUMN_NAME = 'pjt_project_id' 
            AND REFERENCED_TABLE_NAME IS NOT NULL"
        );

        if (empty($foreignKeys) && Schema::hasColumn('transactions', 'pjt_project_id')) {
            try {
                Schema::table('transactions', function (Blueprint $table) {
                    $table->foreign('pjt_project_id')
                        ->references('id')->on('pjt_projects')
                        ->onDelete('cascade');
                });
            } catch (\Exception $e) {
                // Foreign key might already exist or table doesn't exist, ignore
            }
        }

        // Check if column exists before adding
        if (!Schema::hasColumn('transactions', 'pjt_title')) {
            Schema::table('transactions', function (Blueprint $table) {
                $table->string('pjt_title')
                    ->nullable()
                    ->after('pjt_project_id');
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
        // Schema::dropIfExists('transactions');
    }
}
