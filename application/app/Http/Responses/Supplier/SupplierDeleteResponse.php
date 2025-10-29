<?php

namespace App\Http\Responses\Supplier;

use App\Http\Responses\BaseResponse;

class SupplierDeleteResponse extends BaseResponse
{
    public function toResponse($request)
    {
        if ($this->getPayload('error')) {
            $this->addNotification($this->getPayload('error'), 'error');
            return $this->send();
        }

        $html = $this->renderView('bid::components.table', [
            'data' => collect($this->data),
        ]);
        $this->replaceDom('.bid_package_table_wrapper', $html);
        $this->addNotification('lang.bpm_delete_success');

        return $this->send();
    }
}
