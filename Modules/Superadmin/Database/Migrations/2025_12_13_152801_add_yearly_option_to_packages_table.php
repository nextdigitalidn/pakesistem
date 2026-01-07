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
        Schema::table('packages', function (Blueprint $table) {
            if (!Schema::hasColumn('packages', 'enable_yearly_option')) {
                $table->boolean('enable_yearly_option')->default(0)->after('price');
            }
            if (!Schema::hasColumn('packages', 'yearly_price')) {
                $table->decimal('yearly_price', 22, 4)->nullable()->after('enable_yearly_option');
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
        Schema::table('packages', function (Blueprint $table) {
            if (Schema::hasColumn('packages', 'enable_yearly_option')) {
                $table->dropColumn('enable_yearly_option');
            }
            if (Schema::hasColumn('packages', 'yearly_price')) {
                $table->dropColumn('yearly_price');
            }
        });
    }
};
