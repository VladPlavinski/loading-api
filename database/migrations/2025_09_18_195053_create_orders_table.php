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
       Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->tinyText("g_number");
            $table->dateTime("date")->useCurrent();
            $table->date("last_change_date")->nullable();
            $table->tinyText("supplier_article")->nullable();
            $table->tinyText("tech_size")->nullable();
            $table->tinyText("barcode")->nullable();
            $table->float("total_price", 13)->nullable();
            $table->tinyInteger("discount_percent")->nullable();
            $table->string("warehouse_name")->nullable();
            $table->string("oblast")->nullable();
            $table->integer("income_id")->nullable();
            $table->integer("odid")->nullable();
            $table->integer("nm_id")->nullable();
            $table->tinyText("subject")->nullable();
            $table->tinyText("category")->nullable();
            $table->tinyText("brand")->nullable();
            $table->boolean("is_cancel")->nullable()->default(false);
            $table->date("cancel_dt")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
