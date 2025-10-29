<?php


namespace App\Models\MidTermInvestmentPlans;

use Illuminate\Database\Eloquent\Model;

class ProjectPriorities extends Model
{
    const string PG_A = 'Group_A';
    const string PG_B = 'Group_B';
    const string PG_C = 'Group_C';

    const array ProjectGroup = [
        self::PG_A => 'Group A',
        self::PG_B => 'Group B',
        self::PG_C => 'Group C',
    ];

    protected $table = 'mtip_project_priorities';
}
