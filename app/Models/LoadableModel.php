<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

abstract class LoadableModel extends Model
{
    public $timestamps = false;

    protected $additionalData = [];

    public function getAdditionalData(): array
    {
        return $this->additionalData;
    }

}
