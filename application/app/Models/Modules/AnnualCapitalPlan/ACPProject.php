<?php

namespace App\Models\Modules\AnnualCapitalPlan;

use Illuminate\Database\Eloquent\Model;

class ACPProject extends Model
{
    protected $table = 'acp_annual_capital_projects';

    protected $fillable = [
        'plan_id',
        'name',
        'objective',
        'location',
        'scale',
        'total_investment',
        'capital_source',
        'duration',
        'allocation',
        'note',
    ];

    public function plan()
    {
        return $this->belongsTo(ACPPlan::class, 'plan_id');
    }
}
