<?php

namespace App\Models\MidTermInvestmentPlans;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MidTermInvestmentPlans extends Model
{
    use SoftDeletes;

    const string AA_National_Assembly = 'national_assembly';
    const string AA_Prime_Minister = 'prime_minister';
    const string AA_Ministry_Local = 'ministry_local';

    const array ApprovalAuthority = [
        self::AA_National_Assembly => 'Quốc hội',
        self::AA_Prime_Minister => 'Thủ tướng',
        self::AA_Ministry_Local => 'Bộ/Địa phương',
    ];

    protected $table = 'mtip_mid_term_investment_plans';

    public function previousPeriodResults(): HasMany
    {
        return $this->hasMany(PreviousPeriodResults::class, 'mid_term_investment_plan_id');
    }

    public function investmentStructures(): HasMany
    {
        return $this->hasMany(InvestmentStructures::class, 'mid_term_investment_plan_id');
    }

    public function capitalSources(): HasMany
    {
        return $this->hasMany(CapitalSources::class, 'mid_term_investment_plan_id');
    }

    public function odaLoans(): HasMany
    {
        return $this->hasMany(OdaLoans::class, 'mid_term_investment_plan_id');
    }

    public function sectorCapitals(): HasMany
    {
        return $this->hasMany(SectorCapitals::class, 'mid_term_investment_plan_id');
    }

    public function projectPriorities(): HasMany
    {
        return $this->hasMany(ProjectPriorities::class, 'mid_term_investment_plan_id');
    }
}
