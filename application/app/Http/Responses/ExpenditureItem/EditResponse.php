<?php

namespace App\Http\Responses\ExpenditureItem;

use App\Http\Responses\BaseResponse;

class EditResponse extends BaseResponse
{
    public function toResponse($request)
    {
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        $html = view('pages/expenditure_item/edit-inc', compact(
            'data',
            'projects',
            'investors',
            'contractors'
        ))->render();

        $jsondata['dom_html'][] = [
            'selector' => '#commonModalBody',
            'action' => 'replace',
            'value' => $html
        ];

        $jsondata['dom_visibility'][] = [
            'selector' => '#commonModal',
            'action' => 'show-modal'
        ];

        $jsondata['notification'] = [
            'type' => 'info',
            'value' => 'Đang chỉnh sửa khoản mục chi'
        ];

        return response()->json($jsondata);
    }
}
