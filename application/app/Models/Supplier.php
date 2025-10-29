<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    const Type_Organization = 'organization';
    const Type_Business = 'business';
    const Type_Individual = 'individual';

    const TYPE = [
        self::Type_Organization => 'Tổ chức',
        self::Type_Business => 'Doanh nghiệp',
        self::Type_Individual => 'Cá nhân',
    ];

    const LegalStatus_Operating = 'operating';
    const LegalStatus_Resolving = 'resolving';
    const LegalStatus_Revoked = 'revoked';
    const LegalStatus_Payment_Suspended = 'payment_suspended';

    const LEGAL_STATUS = [
        self::LegalStatus_Operating => 'Đang hoạt động',
        self::LegalStatus_Resolving => 'Đang giải thể',
        self::LegalStatus_Revoked => 'Bị thu hồi',
        self::LegalStatus_Payment_Suspended => 'Tạm dừng thanh toán',
    ];
}
