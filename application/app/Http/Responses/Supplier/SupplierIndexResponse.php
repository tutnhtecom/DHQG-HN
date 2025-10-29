<?php

namespace App\Http\Responses\Supplier;

use App\Http\Responses\BaseResponse;

class SupplierIndexResponse extends BaseResponse
{
    public function toResponse($request): mixed
    {
        if (!$request->ajax()) {
            return view('supp::index', $this->buildViewData());
        }

        $html = $this->renderView('supp::components.table', [
            'data' => collect($this->data->getItems()),
        ]);

        return $this->replaceDom('.supplier_table_wrapper', $html)->send();
    }
}
