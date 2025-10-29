<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BidPackagePhase extends Model
{
    protected $table = 'bid_package_phases';

    protected $fillable = [
        'bid_package_id',
        'title',
        'price'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];

    public function bidPackage()
    {
        return $this->belongsTo(BidPackageManagement::class, 'bid_package_id');
    }
}
