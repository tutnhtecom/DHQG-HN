<?php

namespace App\Http\Responses\NationalTargetProgram;

use App\Http\Responses\BaseResponse;

class IndexResponse extends BaseResponse
{
    public function toResponse($request): mixed
    {
        if (!$request->ajax()) {
            return view('bid::index', $this->buildViewData());
        }

        $html = $this->renderView('bid::components.table', [
            'data' => collect($this->data),
        ]);

        $queryParams = array_filter($request->only(bid_query_keys()), static function ($value) {
            return $value !== null && $value !== '';
        });

        $this->replaceUrl($queryParams);

        return $this->replaceDom('.bid_package_table_wrapper', $html)->send();
    }
}
