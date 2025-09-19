<?php

namespace App\Models;

use \App\Models\LoadableModel;

class Income extends LoadableModel
{
    protected $additionalData = [
        'dateFrom' => 'past',
        'dateTo' => 'current',
    ];

    protected $fillable = [
        "income_id",
        "number",
        "date",
        "last_change_date",
        "supplier_article",
        "tech_size",
        "barcode",
        "quantity",
        "total_price",
        "date_close",
        "warehouse_name",
        "nm_id",
    ];
}
