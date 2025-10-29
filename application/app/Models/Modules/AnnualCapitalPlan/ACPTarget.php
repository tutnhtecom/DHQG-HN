<?php

namespace App\Models\Modules\AnnualCapitalPlan;

use Illuminate\Database\Eloquent\Model;

class ACPTarget extends Model
{
    protected $table = 'acp_annual_capital_targets';

    protected $fillable = [
        'plan_id',
        'title',
        'result',
    ];

    public function plan()
    {
        return $this->belongsTo(ACPPlan::class, 'plan_id');
    }
}
