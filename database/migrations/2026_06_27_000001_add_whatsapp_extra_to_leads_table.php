<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWhatsappExtraToLeadsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('leads', 'whatsapp_extra')) {
            Schema::table('leads', function (Blueprint $table) {
                $table->json('whatsapp_extra')->nullable()->after('whatsapp');
            });
        }
    }

    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn('whatsapp_extra');
        });
    }
}
