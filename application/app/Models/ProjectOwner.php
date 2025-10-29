<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectOwner extends Model
{
    use SoftDeletes, HasFactory;
    protected $table = "project_owner";
    protected $fillable = [
        'id','investor_name','investor_type','business_code','head_office_address','contact_phone',
        'contact_email','legal_documents','equity_capital','capital_mobilization_plan',
        'financial_documents','similar_projects_count','experience_description','experience_documents',
        'created_by','updated_by','deleted_by','created_at','updated_at','deleted_at'
    ];

    const DOANH_NGHIEP_VIET_NAM = 'doanh_nghiep_viet_nam';
    const NHA_DAU_TU_NUOC_NGOAI = 'nha_dau_tu_nuoc_ngoai';
    const TO_CHUC_KINH_TE_CO_VON_DAU_TU_NUOC_NGOAI = 'to_chuc_kinh_te_co_von_dau_tu_nuoc_ngoai';
    const CA_NHAN_VIET_NAM = 'ca_nhan_viet_nam';
    const CA_NHAN_NUOC_NGOAI = 'ca_nhan_nuoc_ngoai';
    const LIEN_DANH_NHA_DAU_TU = 'lien_danh_nha_dau_tu';

    const INVESTOR_TYPES = [
        self::DOANH_NGHIEP_VIET_NAM => 'Doanh nghiệp Việt Nam',
        self::NHA_DAU_TU_NUOC_NGOAI => 'Nhà đầu tư nước ngoài',
        self::TO_CHUC_KINH_TE_CO_VON_DAU_TU_NUOC_NGOAI => 'Tổ chức kinh tế có vốn đầu tư nước ngoài',
        self::CA_NHAN_VIET_NAM => 'Cá nhân Việt Nam',
        self::CA_NHAN_NUOC_NGOAI => 'Cá nhân nước ngoài',
        self::LIEN_DANH_NHA_DAU_TU => 'Liên danh nhà đầu tư',
    ];
    
    public function project_management(){
        return $this->hasMany(ProjectManager::class, 'project_owner_id', 'id');
    }
}
