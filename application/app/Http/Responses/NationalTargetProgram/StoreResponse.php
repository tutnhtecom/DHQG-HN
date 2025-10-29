<?php

namespace App\Http\Responses\NationalTargetProgram;

use App\Http\Responses\BaseResponse;

class StoreResponse extends BaseResponse
{
    public function toResponse($request)
    {
        $this->addNotification('lang.request_has_been_completed');
        $this->closeModal();

        return $this->send();
    }
}
