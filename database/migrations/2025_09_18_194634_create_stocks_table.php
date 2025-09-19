<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->date("date")->useCurrent();
            $table->date("last_change_date")->nullable();
            $table->tinyText("supplier_article")->nullable();
            $table->tinyText("tech_size")->nullable();
            $table->tinyText("barcode")->nullable();
            $table->integer("quantity")->nullable();
            $table->boolean("is_supply")->nullable()->default(false);
            $table->boolean("is_realization")->nullable()->default(false);
            $table->integer("quantity_full")->nullable();
            $table->string("warehouse_name")->nullable();
            $table->tinyInteger("in_way_to_client")->nullable();
            $table->tinyInteger("in_way_from_client")->nullable();
            $table->integer("nm_id")->nullable();
            $table->tinyText("subject")->nullable();
            $table->tinyText("category")->nullable();
            $table->tinyText("brand")->nullable();
            $table->tinyText("sc_code")->nullable();
            $table->integer("price")->nullable();
            $table->tinyInteger("discount")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
