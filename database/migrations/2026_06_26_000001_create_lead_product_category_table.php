<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateLeadProductCategoryTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('lead_product_category')) {
            Schema::create('lead_product_category', function (Blueprint $table) {
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('product_category_id');
                $table->primary(['lead_id', 'product_category_id']);
                $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');
                $table->foreign('product_category_id')->references('id')->on('product_categories')->onDelete('cascade');
            });
        }

        // Migrate existing single-category data into the pivot table (including soft-deleted leads)
        if (Schema::hasColumn('leads', 'product_category_id')) {
            DB::table('leads')
                ->whereNotNull('product_category_id')
                ->orderBy('id')
                ->select('id', 'product_category_id')
                ->each(function ($lead) {
                    DB::table('lead_product_category')->insertOrIgnore([
                        'lead_id'             => $lead->id,
                        'product_category_id' => $lead->product_category_id,
                    ]);
                });

            Schema::table('leads', function (Blueprint $table) {
                $table->dropForeign(['product_category_id']);
                $table->dropColumn('product_category_id');
            });
        }
    }

    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->unsignedBigInteger('product_category_id')->nullable()->after('lead_status_id');
            $table->foreign('product_category_id')->references('id')->on('product_categories')->nullOnDelete();
        });

        Schema::dropIfExists('lead_product_category');
    }
}
