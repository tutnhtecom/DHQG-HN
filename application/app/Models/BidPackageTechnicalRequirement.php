<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BidPackageTechnicalRequirement extends Model
{
    protected $table = 'bid_package_technical_requirements';

    protected $fillable = [
        'bid_package_id',
        'title',
        'content',
        'file_path'
    ];

    public function bidPackage()
    {
        return $this->belongsTo(BidPackageManagement::class, 'bid_package_id');
    }
}
