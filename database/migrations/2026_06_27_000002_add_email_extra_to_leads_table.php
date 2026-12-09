<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmailExtraToLeadsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('leads', 'email_extra')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->json('email_extra')->nullable()->after('email');
            });
        }
    }

    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('email_extra');
        });
    }
}
