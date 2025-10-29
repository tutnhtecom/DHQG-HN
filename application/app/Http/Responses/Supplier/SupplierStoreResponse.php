<?php

namespace App\Http\Responses\Supplier;

use App\Http\Responses\BaseResponse;

class SupplierStoreResponse extends BaseResponse
{
    public function toResponse($request)
    {
        $this->addNotification('lang.request_has_been_completed');
        $this->closeModal();

        return $this->send();
    }
}
