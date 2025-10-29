<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpenditureItem extends Model
{
    use HasFactory;
    use softDeletes;

    protected $table = 'expenditure_items';

    protected $fillable = [
        'creator_name','created_date',
        'item_name','item_code','item_type','project_id',
        'execution_unit','investor_id','contractor_id',
        'description','work_volume','unit','usage_standard',
        'unit_price','direct_cost','indirect_cost','reserve_cost','total_estimate',
        'cost_method','other_method_detail','is_confirmed',
        'created_by','updated_by','deleted_by'
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_confirmed' => 'boolean',
        'created_date' => 'date',
    ];

    public function attachments()
    {
        return $this->hasMany(\App\Models\ExpenditureFile::class, 'expenditure_item_id');
    }

    public function proofFiles()
    {
        return $this->hasMany(\App\Models\ExpenditureProofFile::class, 'expenditure_item_id');
    }

}
