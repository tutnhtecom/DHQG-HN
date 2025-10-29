<?php

namespace App\Http\Responses\ExpenditureItem;

use App\Http\Responses\BaseResponse;

class IndexResponse extends BaseResponse
{
    public function toResponse($request)
    {
        try {
            foreach ($this->payload as $key => $value) {
                $$key = $value;
            }

            if ($request->ajax() || in_array(request('action'), ['load', 'sort', 'search'])) {

                switch (request('action')) {
                    case 'load':
                        $template = 'pages.expenditure_item.ajax';
                        $dom_container = '#team-td-container';
                        $dom_action = 'append';
                        break;

                    case 'sort':
                        $template = 'pages.expenditure_item.ajax';
                        $dom_container = '#team-td-container';
                        $dom_action = 'replace';
                        break;

                    case 'search':
                        $template = 'pages.expenditure_item.ajax';
                        $dom_container = '#team-table-wrapper';
                        $dom_action = 'replace';
                        break;

                    default:
                        $template = 'pages.expenditure_item.ajax';
                        $dom_container = '#team-td-container';
                        $dom_action = 'append';
                        break;
                }

                if ($data->currentPage() < $data->lastPage()) {
                    $url = loadMoreButtonUrl($data->currentPage() + 1, request('source'));
                    $jsondata['dom_attributes'][] = [
                        'selector' => '#load-more-button',
                        'attr' => 'data-url',
                        'value' => $url,
                    ];
                    $jsondata['dom_visibility'][] = [
                        'selector' => '.loadmore-button-container',
                        'action' => 'show',
                    ];
                } else {
                    $jsondata['dom_visibility'][] = [
                        'selector' => '.loadmore-button-container',
                        'action' => 'hide',
                    ];
                }

                $html = view($template, compact('data'))->render();
                $jsondata['dom_html'][] = [
                    'selector' => $dom_container,
                    'action' => $dom_action,
                    'value' => $html,
                ];

                return response()->json($jsondata);
            }

            $page['url'] = loadMoreButtonUrl($data->currentPage() + 1, request('source'));
            $page['loading_target'] = 'team-td-container';
            $page['visibility_show_load_more'] = ($data->currentPage() < $data->lastPage());

            return view('pages.expenditure_item.index', compact('page', 'data'))->render();
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 403,
                'message' => $th->getMessage(),
            ]);
        }
    }
}
