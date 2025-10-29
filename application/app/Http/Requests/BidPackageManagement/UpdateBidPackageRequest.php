<?php

namespace App\Http\Requests\BidPackageManagement;

class UpdateBidPackageRequest extends CreateBidPackageRequest
{
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'code' => 'required|string|max:100|unique:bid_package_management,code,' . $this->bid_package,
        ];
    }
}
