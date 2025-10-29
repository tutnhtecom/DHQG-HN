<?php

namespace App\Models\Modules\AnnualCapitalPlan;

use Illuminate\Database\Eloquent\Model;

class ACPExpectedResult extends Model
{
    protected $table = 'acp_annual_capital_expected_results';

    protected $fillable = [
        'plan_id',
        'indicator',
        'expected_value',
    ];

    public function plan()
    {
        return $this->belongsTo(ACPPlan::class, 'plan_id');
    }
}
