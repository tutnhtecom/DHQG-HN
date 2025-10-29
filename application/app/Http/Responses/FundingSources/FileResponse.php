<?php

namespace App\Http\Responses\FundingSources;

use App\Http\Responses\BaseResponse;

class FileResponse extends BaseResponse
{
    public function toResponse($request)
    {        
        $this->addNotification('lang.request_has_been_completed');
        return $this->send();
    }
}
