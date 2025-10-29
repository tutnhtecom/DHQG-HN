<?php

namespace App\Http\Responses\AnnualCapitalPlan;

use App\Http\Responses\BaseResponse;

class IndexResponse extends BaseResponse
{
    public function toResponse($request)
    {
        if (!$request->ajax()) {
            return view('acp::index', $this->buildViewData(true));
        }

        $html = $this->renderView('acp::components.table', [
            'data' => collect($this->data),
        ]);


        $queryParams = array_filter($request->only(bid_query_keys()), static function ($value) {
            return $value !== null && $value !== '';
        });

        $this->replaceUrl($queryParams);

        return $this->replaceDom('.annual_capital_plan_table_wrapper', $html)->send();
    }
}
