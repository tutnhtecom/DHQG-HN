<?php

namespace App\Http\Responses\AnnualCapitalPlan;

use App\Http\Responses\BaseResponse;

class StoreResponse extends BaseResponse
{
    public function toResponse($request)
    {
        $this->addNotification('lang.request_has_been_completed');
        $this->closeModal();

        return $this->send();
        return response()->json([
            'status' => true,
            'notification' => [
                'type' => 'success',
                'value' => __('lang.request_has_been_completed')
            ],
            'data' => $this->payload['data'],
            'dom_visibility' => [
                array('selector' => '#commonModal', 'action' => 'close-modal')
            ]
        ]);
    }
}
