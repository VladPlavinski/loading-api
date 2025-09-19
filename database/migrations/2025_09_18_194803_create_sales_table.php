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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->tinyText("g_number");
            $table->date("date")->useCurrent();
            $table->date("last_change_date")->nullable();
            $table->tinyText("supplier_article")->nullable();
            $table->tinyText("tech_size")->nullable();
            $table->tinyText("barcode")->nullable();
            $table->float("total_price", 13)->nullable();
            $table->tinyInteger("discount_percent")->nullable();
            $table->boolean("is_supply")->nullable()->default(false);
            $table->boolean("is_realization")->nullable()->default(false);
            $table->tinyText("promo_code_discount")->nullable();
            $table->string("warehouse_name")->nullable();
            $table->string("country_name")->nullable();
            $table->string("oblast_okrug_name")->nullable();
            $table->string("region_name")->nullable();
            $table->integer("income_id")->nullable();
            $table->tinyText("sale_id")->nullable();
            $table->integer("odid")->nullable();
            $table->tinyInteger("spp")->nullable();
            $table->float("for_pay", 13)->nullable();
            $table->float("finished_price", 13)->nullable();
            $table->float("price_with_disc", 13)->nullable();
            $table->integer("nm_id")->nullable();
            $table->tinyText("subject")->nullable();
            $table->tinyText("category")->nullable();
            $table->tinyText("brand")->nullable();
            $table->boolean("is_storno")->nullable()->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
