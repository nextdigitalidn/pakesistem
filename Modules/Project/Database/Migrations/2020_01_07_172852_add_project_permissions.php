<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;

class AddProjectPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Use firstOrCreate to avoid duplicate permission errors
        Permission::firstOrCreate(['name' => 'project.create_project']);
        Permission::firstOrCreate(['name' => 'project.edit_project']);
        Permission::firstOrCreate(['name' => 'project.delete_project']);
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
}
