<?php

namespace App\Http\Responses\TestFlow;

use App\Http\Responses\BaseResponse;

class UpdateResponse extends BaseResponse
{
    public function toResponse($request)
    {
        return response()->json([
            'status' => true,
            'notification' => [
                'type' => 'success',
                'value' => __('lang.request_has_been_completed')
            ],
            'data' => $this->payload['data']
        ]);
    }
}
