<?php

namespace App\Http\Responses\Supplier;

use App\Http\Responses\BaseResponse;

class SupplierCreateResponse extends BaseResponse
{
    public function toResponse($request)
    {
        $html = $this->renderView('supp::add_edit_modal', [
            'data' => collect(),
        ]);

        $this->replaceDom('#commonModalBody', $html);
        $this->domVisibility('#commonModalFooter', 'show');

        return $this->send();
    }
}
