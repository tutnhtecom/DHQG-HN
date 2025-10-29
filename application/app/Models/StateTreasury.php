<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StateTreasury extends Model
{
    use SoftDeletes, HasFactory;
    const CURRENCY_VND = 'VND';
    const CURRENCY_FOREIGN = 'FOREIGN';

    const CURRENCY_TYPE = [
        self::CURRENCY_VND => 'Đồng Việt Nam',
        self::CURRENCY_FOREIGN => 'Ngoại tệ',
    ];  
    
    const PAYMENT_DEPOSIT_ACCOUNT       = 'tai_khoan_tien_gui_thanh_toan';
    const COLLECTION_DEPOSIT_ACCOUNT    = 'tai_khoan_tien_gui_chuyen_thu';
    const DISBURSEMENT_DEPOSIT_ACCOUNT  = 'tai_khoan_tien_gui_chuyen_chi';
    const TEMPORARY_HOLD_ACCOUNT        = 'tai_khoan_tam_giu_tam_thu';
    const CAPITAL_CONSTRUCTION_DEPOSIT_ACCOUNT = 'tai_khoan_tien_gui_von_dau_tu_xay_dung_co_ban';
    const ADVANCE_REIMBURSEMENT_ACCOUNT = 'tai_khoan_tam_ung_hoan_ung';
    const BUDGET_ESTIMATE_ACCOUNT       = 'tai_khoan_du_toan';

    const ACCOUNT_TYPE = [
        self::PAYMENT_DEPOSIT_ACCOUNT => "Tài khoản tiền gửi thanh toán (TK thanh toán)",
        self::COLLECTION_DEPOSIT_ACCOUNT => "Tài khoản tiền gửi chuyên thu (thu NSNN, phí, lệ phí, …)",
        self::DISBURSEMENT_DEPOSIT_ACCOUNT => "Tài khoản tiền gửi chuyên chi (chi NSNN, chi thường xuyên, chi đầu tư, …)",
        self::TEMPORARY_HOLD_ACCOUNT => "Tài khoản tạm giữ / tạm thu (tiền bảo lãnh, ký quỹ, đặt cọc, …)",
        self::CAPITAL_CONSTRUCTION_DEPOSIT_ACCOUNT => "Tài khoản tiền gửi vốn đầu tư xây dựng cơ bản",
        self::ADVANCE_REIMBURSEMENT_ACCOUNT => "Tài khoản tạm ứng / hoàn ứng",
        self::BUDGET_ESTIMATE_ACCOUNT => "Tài khoản dự toán (đơn vị sử dụng ngân sách mở tại KBNN)",
    ];

    protected $table = "state_treasury";
    protected $fillable = [
        'id','unit_name','unit_code','parent_agency','contact_address','phone','email',
        'account_name','account_number','account_type','currency_type','account_opened_at',
        'treasury_name','treasury_code','treasury_address','legal_representative_name',
        'legal_representative_position','legal_representative_id','legal_representative_issued_date',
        'legal_representative_issued_place','authorized_person_name','authorized_person_position',
        'authorized_person_id','authorized_person_issued_date','authorized_person_issued_place',
        'contact_phone','contact_email','created_at','updated_at'
    ];
}
