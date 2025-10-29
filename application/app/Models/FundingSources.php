<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FundingSources extends Model
{
    use SoftDeletes, HasFactory;
    protected $table = "funding_sources";

    const CENTRAL_BUDGET                    = 'ngan_sach_trung_uong';
    const LOCAL_BUDGET                      = 'ngan_sach_dia_phuong';
    const ODA_CAPITAL                       = 'von_oda';
    const FOREIGN_PREFERENTIAL_LOAN         = 'von_vay_uu_dai_nuoc_ngoai';
    const GOVERNMENT_BOND_CAPITAL           = 'von_trai_phieu_chinh_phu';
    const COMMERCIAL_LOAN_CAPITAL           = 'von_vay_thuong_mai';
    const ENTERPRISE_CAPITAL                = 'von_doanh_nghiep';
    const OTHER_LOAN_CAPITAL                = 'von_vay_khac';
    const COUNTERPART_CAPITAL               = 'von_doi_ung';

    const CAPITAL_SOURCE = [
        self::CENTRAL_BUDGET                => "Ngân sách trung ương",
        self::LOCAL_BUDGET                  => "Ngân sách địa phương",
        self::ODA_CAPITAL                   => "Vốn ODA",
        self::FOREIGN_PREFERENTIAL_LOAN     => "Vốn vay ưu đãi nước ngoài",
        self::GOVERNMENT_BOND_CAPITAL       => "Vốn trái phiếu Chính phủ",
        self::COMMERCIAL_LOAN_CAPITAL       => "Vốn vay thương mại",
        self::ENTERPRISE_CAPITAL            => "Vốn doanh nghiệp",
        self::OTHER_LOAN_CAPITAL            => "Vốn vay khác",
        self::COUNTERPART_CAPITAL           => "Vốn đối ứng",
    ];

    const DA_GIAI_NGAN              = 'da_giai_ngan';
    const DANG_CHO_GIAI_NGAN        = 'dang_cho_giai_ngan';
    const DA_SU_DUNG_HET            = 'da_su_dung_het';

    const FUNDING_STATUS = [
        self::DA_GIAI_NGAN          => "Đã giải ngân",
        self::DANG_CHO_GIAI_NGAN    => "Đang chờ giải ngân",
        self::DA_SU_DUNG_HET        => "Đã sử dụng hết",        
    ];

    public function funding_sources(){
        return $this->hasMany(ProjectManager::class, 'funding_source_id', 'id');
    }
    
}
