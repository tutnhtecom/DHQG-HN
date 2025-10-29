<?php

namespace App\Models\Modules\AnnualCapitalPlan;

use Illuminate\Database\Eloquent\Model;

class ACPAttachment extends Model
{
    protected $table = 'acp_annual_capital_attachments';

    protected $fillable = [
        'plan_id',
        'file_path',
        'file_name',
    ];

    public function plan()
    {
        return $this->belongsTo(ACPPlan::class, 'plan_id');
    }
}
