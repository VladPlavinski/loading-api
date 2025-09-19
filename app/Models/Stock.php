<?php

namespace App\Models;

use \App\Models\LoadableModel;

class Stock extends LoadableModel
{
    protected $additionalData = [
        'dateFrom' => 'current',
    ];

    protected $fillable = [
        "date",
        "last_change_date",
        "supplier_article",
        "tech_size",
        "barcode",
        "quantity",
        "is_supply",
        "is_realization",
        "quantity_full",
        "warehouse_name",
        "in_way_to_client",
        "in_way_from_client",
        "nm_id",
        "subject",
        "category",
        "brand",
        "sc_code",
        "price",
        "discount",
    ];
}
