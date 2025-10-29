<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectManagement extends Model
{
    use HasFactory, SoftDeletes;

    const ALLOCATION_WITH_FEE       = 'giao_dat_co_thu_tien_su_dung_dat';
    const ALLOCATION_WITHOUT_FEE    = 'giao_dat_khong_thu_tien_su_dung_dat';
    const LEASE_ANNUAL              = 'thue_dat_tra_tien_hang_nam';
    const LEASE_LUMPSUM             = 'thue_dat_tra_tien_mot_lan_cho_ca_thoi_gian_thue';

    const LAND_TYPE = [
        self::ALLOCATION_WITH_FEE       => 'Giao đất có thu tiền sử dụng đất',
        self::ALLOCATION_WITHOUT_FEE    => 'Giao đất không thu tiền sử dụng đất',
        self::LEASE_ANNUAL              => 'Thuê đất trả tiền hàng năm',
        self::LEASE_LUMPSUM             => 'Thuê đất trả tiền một lần cho cả thời gian thuê',
    ];

    
    protected $table="project_management";
    
    public function create_by(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function update_by(){
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
    public function delete_by(){
        return $this->belongsTo(User::class, 'deleted_by', 'id');
    }
    public function project_owner(){
        return $this->belongsTo(ProjectOwner::class, 'project_owner_id', 'id');
    }
    public function project_schedules(){
        return $this->hasMany(ProjectSchedules::class, 'project_management_id', 'id');
    }
    public function project_files(){
        return $this->hasMany(ProjectFiles::class, 'project_management_id', 'id');
    }
    public function funding_sources(){
        return $this->belongsTo(FundingSources::class, 'funding_source_id', 'id');
    }
}
