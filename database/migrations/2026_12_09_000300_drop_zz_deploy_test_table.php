<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * TEST CLEANUP MIGRATION
 * Drops the test table `zz_deploy_test`.
 * Proves that database REMOVALS also auto-deploy.
 */
class DropZzDeployTestTable extends Migration
{
    public function up()
    {
        Schema::dropIfExists('zz_deploy_test');
    }

    public function down()
    {
        // intentionally empty (test cleanup)
    }
}
