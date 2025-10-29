<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [index] process for the contacts
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Contacts;

use App\Http\Responses\BaseResponse;

class IndexResponse extends BaseResponse
{
    public function toResponse($request)
    {           
        if (!$request->ajax()) {
            return view('us::wrapper', [
                'payload'   => $this->payload,
                'page'      => $this->payload['page'],
                'contacts'  => $this->data,
            ]);
        }
        
        $html = $this->renderView('us::components.table.table', [
            'contacts' => collect($this->data),
        ]);

        $queryParams = array_filter($request->only(bid_query_keys()), static function ($value) {
            return $value !== null && $value !== '';
        });

        $this->replaceUrl($queryParams);

        return $this->replaceDom('.users_table_card', $html)->send();
    }
}
