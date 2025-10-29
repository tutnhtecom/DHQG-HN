<?php

namespace App\Http\Responses\BidPackage;

use App\Http\Responses\BaseResponse;

class IndexResponse extends BaseResponse
{
    public function toResponse($request): mixed
    {
        if (!$request->ajax()) {
            return view('bid::index', $this->buildViewData(true));
        }

        $html = $this->renderView('bid::components.table', [
            'data' => collect($this->data->getItems()),
        ]);

        $queryParams = array_filter($request->only(bid_query_keys()), static function ($value) {
            return $value !== null && $value !== '';
        });

        $this->replaceUrl($queryParams);
        $this->replaceDom('#nav-pagination', $this->data->getPaginateHtml('middle', 5, true));

        return $this->replaceDom('.bid_package_table_wrapper', $html)->send();
    }
}
