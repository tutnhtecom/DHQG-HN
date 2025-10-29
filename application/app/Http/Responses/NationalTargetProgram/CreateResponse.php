<?php

namespace App\Http\Responses\NationalTargetProgram;

use App\Http\Responses\BaseResponse;

class CreateResponse extends BaseResponse
{
    public function toResponse($request)
    {
        $html = $this->renderView('ntp::add_edit_modal', [
            'data' => collect(),
        ]);

        $this->replaceDom('#commonModalBody', $html);
        $this->domVisibility('#commonModalFooter', 'show');

        return $this->send();
    }
}
