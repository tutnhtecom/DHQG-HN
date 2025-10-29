<?php

namespace App\Http\Responses\AnnualCapitalPlan;

use App\Http\Responses\BaseResponse;

class EditResponse extends BaseResponse
{
    public function toResponse($request)
    {
//        $payload = $this->payload;
//        return view('pages.public_investment_plan.modal.edit', compact('payload'));

        if (empty($this->data)) {
            //
        }

        $html = $this->renderView('acp::add_edit_modal', [
            'data' => collect($this->data),
        ]);

        $this->replaceDom('#commonModalBody', $html);

        return $this->send();
    }
}
