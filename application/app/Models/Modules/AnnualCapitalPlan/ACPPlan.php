<?php

namespace App\Models\Modules\AnnualCapitalPlan;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ACPPlan extends Model
{
    use SoftDeletes;

    protected $table = 'acp_annual_capital_plans';

    protected $fillable = [
        'agency_name',
        'agency_code',
        'agency_address',
        'creator_name',
        'creator_position',
        'contact_phone',
        'contact_email',
        'plan_year',
        'plan_created_date',
        'previous_summary',
        'previous_limitations',
        'investment_orientation',
        'investment_goals',
        'total_investment',
        'capital_analysis',
        'central_budget',
        'local_budget',
        'oda_loan',
        'management_solutions',
        'proposals',
        'difficulties',
        'proposed_solutions',
        'status',
    ];

    public function targets()
    {
        return $this->hasMany(ACPTarget::class, 'plan_id');
    }

    public function otherCapitals()
    {
        return $this->hasMany(ACPOtherCapital::class, 'plan_id');
    }

    public function projects()
    {
        return $this->hasMany(ACPProject::class, 'plan_id');
    }

    public function expectedResults()
    {
        return $this->hasMany(ACPExpectedResult::class, 'plan_id');
    }

    public function attachments()
    {
        return $this->hasMany(ACPAttachment::class, 'plan_id');
    }
}
