<?php

namespace App\Models\Modules\AnnualCapitalPlan;

use Illuminate\Database\Eloquent\Model;

class ACPOtherCapital extends Model
{
    protected $table = 'acp_annual_capital_other_capitals';

    protected $fillable = [
        'plan_id',
        'source',
        'amount',
    ];

    public function plan()
    {
        return $this->belongsTo(ACPPlan::class, 'plan_id');
    }
}
