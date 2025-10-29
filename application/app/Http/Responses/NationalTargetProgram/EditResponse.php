<?php

namespace App\Http\Responses\NationalTargetProgram;

use App\Http\Responses\BaseResponse;

class EditResponse extends BaseResponse
{
    public function toResponse($request)
    {
        if (empty($this->data)) {
            //
        }

        $html = $this->renderView('pages.bid_package.add_edit_modal', [
            'data' => collect($this->data),
        ]);

        $this->replaceDom('#commonModalBody', $html);

        return $this->send();
    }
}
