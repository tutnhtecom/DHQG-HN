<?php

namespace App\Http\Responses\ExpenditureItem;
use Illuminate\Contracts\Support\Responsable;

class UpdateResponse implements Responsable {

    private $payload;

    public function __construct($payload = array()) {
        $this->payload = $payload;
    }

    public function toResponse($request) {
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        $html = view('pages/expenditure_item/ajax', ['data' => collect([$data])])->render();

        $jsondata['dom_html'][] = [
            'selector' => "#team_{$data->id}",
            'action' => 'replace-with',
            'value' => $html,
        ];


        $jsondata['dom_visibility'][] = [
            'selector' => '#commonModal',
            'action' => 'close-modal',
        ];

        $jsondata['notification'] = [
            'type' => 'success',
            'value' => 'Khoản mục chi đã được cập nhật thành công!',
        ];

        return response()->json($jsondata);
    }

}
