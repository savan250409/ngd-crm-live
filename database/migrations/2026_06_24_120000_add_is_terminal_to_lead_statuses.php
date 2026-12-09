<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddIsTerminalToLeadStatuses extends Migration
{
    public function up()
    {
        Schema::table('lead_statuses', function (Blueprint $table) {
            $table->boolean('is_terminal')->default(false)->after('is_active');
        });

        DB::table('lead_statuses')
            ->whereIn('name', ['Order Confirmed', 'Lost', 'Closed'])
            ->update(['is_terminal' => true]);
    }

    public function down()
    {
        Schema::table('lead_statuses', function (Blueprint $table) {
            $table->dropColumn('is_terminal');
        });
    }
}
