<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SysRoles extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = "sys_roles";
    
    const IS_ROOT = 1;

    const IS_NOT_ACTIVE = 0;
    const IS_ACTIVE     = 1;

    const ROLE_STATUS = [
        self::IS_NOT_ACTIVE => 'Ngừng hoạt động',
        self::IS_ACTIVE     => 'Đang hoạt động',
    ];
}
