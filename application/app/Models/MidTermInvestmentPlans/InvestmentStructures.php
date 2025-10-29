<?php

namespace App\Models\MidTermInvestmentPlans;

use Illuminate\Database\Eloquent\Model;

class InvestmentStructures extends Model
{
    const string PC_National = 'National';
    const string PC_Provincial = 'Provincial';
    const string PC_Regional = 'Regional';

    const array PlanningCompliance = [
        self::PC_National => 'Quy hoạch quốc gia',
        self::PC_Provincial => 'Quy hoạch tỉnh',
        self::PC_Regional => 'Quy hoạch vùng',
    ];

    protected $table = 'mtip_investment_structures';
}
