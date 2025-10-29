<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectSchedules extends Model
{
    use HasFactory, SoftDeletes;
    protected $table="project_schedules";
    public function project_management(){
        return $this->belongsTo(ProjectManagement::class, 'project_management_id', 'id');
    }
}
