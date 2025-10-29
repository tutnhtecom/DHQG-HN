<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BidPackageManagement extends Model
{
    use SoftDeletes;

    const SELECTION_METHOD_OPEN = 'open_bidding';
    const SELECTION_METHOD_LIMIT = 'limited_bidding';
    const SELECTION_METHOD_DIRECT_CONTRACTING = 'direct_contracting';
    const SELECTION_METHOD_COMPETITIVE_NEGOTIATION = 'competitive_negotiation';
    const SELECTION_METHOD_DIRECT_PROCUREMENT = 'direct_procurement';
    const SELECTION_METHOD_IN_HOUSE = 'in_house';
    const SELECTION_METHOD_CONTRACTOR_IN_SPECIAL_CASES = 'contractor_in_special_cases';

    const SELECTION_METHODS = [
        self::SELECTION_METHOD_OPEN => 'Đấu thầu rộng rãi',
        self::SELECTION_METHOD_LIMIT => 'Đấu thầu hạn chế',
        self::SELECTION_METHOD_DIRECT_CONTRACTING => 'Chỉ định thầu',
        self::SELECTION_METHOD_COMPETITIVE_NEGOTIATION => 'Đàm phán cạnh tranh',
        self::SELECTION_METHOD_DIRECT_PROCUREMENT => 'Mua sắm trực tiếp',
        self::SELECTION_METHOD_IN_HOUSE => 'Tự thực hiện',
        self::SELECTION_METHOD_CONTRACTOR_IN_SPECIAL_CASES => 'Nhà thầu trong các trường hợp đặc biệt',
    ];

    const CONSTRACTOR_SELECTION_METHOD_ONE_ONE = 'one_one';
    const CONSTRACTOR_SELECTION_METHOD_ONE_TWO = 'one_two';
    const CONSTRACTOR_SELECTION_METHOD_TWO_ONE = 'two_one';
    const CONSTRACTOR_SELECTION_METHOD_TWO_TWO = 'two_two';

    const CONSTRACTOR_SELECTION_METHODS = [
        self::CONSTRACTOR_SELECTION_METHOD_ONE_ONE => 'Một giai đoạn một túi hồ sơ',
        self::CONSTRACTOR_SELECTION_METHOD_ONE_TWO => 'Một giai đoạn hai túi hồ sơ',
        self::CONSTRACTOR_SELECTION_METHOD_TWO_ONE => 'Hai giai đoạn một túi hồ sơ',
        self::CONSTRACTOR_SELECTION_METHOD_TWO_TWO => 'Hai giai đoạn hai túi hồ sơ',
    ];

    const CONTRACT_TYPE_LUMP_SUM = 'lump_sum';
    const CONTRACT_TYPE_FIXED_UNIT_PRICE = 'fixed_unit_price';
    const CONTRACT_TYPE_ADJUSTABLE_UNIT_PRICE = 'adjustable_unit_price';
    const CONTRACT_TYPE_COST_REIMBURSEMENT = 'cost_reimbursement';
    const CONTRACT_TYPE_TIME_BASED = 'time_based';

    const CONTRACT_TYPES = [
        self::CONTRACT_TYPE_LUMP_SUM => 'Hợp đồng trọn gói',
        self::CONTRACT_TYPE_FIXED_UNIT_PRICE => 'Hợp đồng theo đơn giá cố định',
        self::CONTRACT_TYPE_ADJUSTABLE_UNIT_PRICE => 'Hợp đồng theo đơn giá điều chỉnh',
        self::CONTRACT_TYPE_TIME_BASED => 'Hợp đồng theo thời gian',
    ];

    protected $table = 'bid_package_management';

    protected $fillable = [
        'name',
        'code',
        'e_tbmt',
        'project',
        'content',
        'price',
        'capital_source',
        'selection_method',
        'contractor_selection_method',
        'contract_type',
        'start_date',
        'end_date',
        'is_monitored',
        'has_additional_purchase',
        'plan_start_date',
        'plan_end_date',
        'prepare_start_date',
        'prepare_end_date',
        'release_start_date',
        'release_end_date',
        'submission_deadline',
        'submission_time',
        'opening_date',
        'evaluation_start_date',
        'evaluation_end_date',
        'approval_date',
        'notes'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_monitored' => 'boolean',
        'has_additional_purchase' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'plan_start_date' => 'date',
        'plan_end_date' => 'date',
        'prepare_start_date' => 'date',
        'prepare_end_date' => 'date',
        'release_start_date' => 'date',
        'release_end_date' => 'date',
        'submission_deadline' => 'date',
        'opening_date' => 'date',
        'evaluation_start_date' => 'date',
        'evaluation_end_date' => 'date',
        'approval_date' => 'date',
    ];

    public function phases()
    {
        return $this->hasMany(BidPackagePhase::class, 'bid_package_id');
    }

    public function additionalPurchases()
    {
        return $this->hasMany(BidPackageAdditionalPurchase::class, 'bid_package_id');
    }

    public function technicalRequirements()
    {
        return $this->hasMany(BidPackageTechnicalRequirement::class, 'bid_package_id');
    }
}
