<?php

namespace App\Models;

use \App\Models\LoadableModel;

class Order extends LoadableModel
{
    protected $additionalData = [
        'dateFrom' => 'past',
        'dateTo' => 'current',
    ];

    protected $fillable = [
        "g_number",
        "date",
        "last_change_date",
        "supplier_article",
        "tech_size",
        "barcode",
        "total_price",
        "discount_percent",
        "warehouse_name",
        "oblast",
        "income_id",
        "odid",
        "nm_id",
        "subject",
        "category",
        "brand",
        "is_cancel",
        "cancel_dt",
    ];
}
