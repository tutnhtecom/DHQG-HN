<?php

namespace App\Http\Responses\AnnualCapitalPlan;

use App\Http\Responses\BaseResponse;

class UpdateResponse extends BaseResponse
{
    public function toResponse($request)
    {
        if ($this->getPayload('error')) {
            $this->addNotification($this->getPayload('error'), 'error');
            return $this->send();
        }

        $html = $this->renderView('acp::components.table', [
            'data' => collect($this->data),
        ]);
        $this->replaceDom('.annual_capital_plan_table_wrapper', $html);
        $this->addNotification('Dữ liệu đã được cập nhật');
        $this->closeModal();

        return $this->send();
    }
}
