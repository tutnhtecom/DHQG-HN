<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BidPackageAdditionalPurchase extends Model
{
    protected $table = 'bid_package_additional_purchases';

    protected $fillable = [
        'bid_package_id',
        'content',
        'estimated_price'
    ];

    protected $casts = [
        'estimated_price' => 'decimal:2'
    ];

    public function bidPackage()
    {
        return $this->belongsTo(BidPackageManagement::class, 'bid_package_id');
    }
}
