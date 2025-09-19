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
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->integer("income_id");
            $table->string("number")->nullable();
            $table->date("date")->useCurrent();
            $table->date("last_change_date")->nullable();
            $table->tinyText("supplier_article")->nullable();
            $table->tinyText("tech_size")->nullable();
            $table->tinyText("barcode")->nullable();
            $table->integer("quantity")->nullable();
            $table->float("total_price", 13)->nullable();
            $table->date("date_close")->nullable();
            $table->string("warehouse_name")->nullable();
            $table->integer("nm_id")->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //Schema::dropIfExists('incomes');
    }
};
