<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToShopProductsTable extends Migration
{
    public function up()
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->integer('stock')->nullable()->after('manage_stock');
            $table->text('description')->nullable()->after('body');
            $table->string('short_description')->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('shop_products', function (Blueprint $table) {
            $table->dropColumn(['stock', 'description', 'short_description']);
        });
    }
} 
