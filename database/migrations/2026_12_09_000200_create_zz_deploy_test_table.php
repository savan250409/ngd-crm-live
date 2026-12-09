<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SAFE TEST MIGRATION
 * Creates a brand-new empty table `zz_deploy_test`.
 * It does NOT touch any existing table or data.
 * Purpose: prove the database auto-deploy works.
 * Remove later with: php artisan migrate:rollback --step=1
 */
class CreateZzDeployTestTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('zz_deploy_test')) {
            Schema::create('zz_deploy_test', function (Blueprint $table) {
                $table->id();
                $table->string('note')->default('auto-deploy test ok');
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('zz_deploy_test');
    }
}
