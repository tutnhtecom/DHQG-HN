<?php

namespace App\Http\Responses\Roles;

use App\Http\Responses\BaseResponse;

class IndexResponse extends BaseResponse {
    public function toResponse($request){
        try {
            //set all data to arrays
            foreach ($this->payload as $key => $value) {
                $$key = $value;
            }           
            
            if (request('source') == 'ext' || request('action') == 'search' || request()->ajax()) {
                switch (request('action')) {
                    //typically from the loadmore button
                    case 'load':
                        $template = 'pages/roles/ajax';
                        $dom_container = '#pm-td-container';
                        $dom_action = 'append';
                        break;

                    //from the sorting links
                    case 'sort':
                        $template = 'pages/roles/ajax';
                        $dom_container = '#pm-td-container';
                        $dom_action = 'replace';
                        break;

                    //from search box or filter panel
                    case 'search':
                        $template = 'pages/roles/table';
                        $dom_container = '#pm-table-wrapper';
                        $dom_action = 'replace-with';
                        break;

                    //template and dom - for ajax initial loading
                    default:
                        $template = 'pages/roles/table';
                        $dom_container = '#embed-content-container';
                        $dom_action = 'replace';
                        break;
                }
                
                if ($roles->currentPage() < $roles->lastPage()) {
                    $url = loadMoreButtonUrl($roles->currentPage() + 1, request('source'));
                    $jsondata['dom_attributes'][] = array(
                        'selector' => '#load-more-button',
                        'attr' => 'data-url',
                        'value' => $url
                    );
                    //load more - visible
                    $jsondata['dom_visibility'][] = array('selector' => '.loadmore-button-container', 'action' => 'show');
                    //load more: (intial load - sanity)
                    $page['visibility_show_load_more'] = true;
                    $page['url'] = $url;
                } else {
                    $jsondata['dom_visibility'][] = array('selector' => '.loadmore-button-container', 'action' => 'hide');
                }
                //flip sorting url for this particular link - only is we clicked sort menu links
                if (request('action') == 'sort') {
                    $sort_url = flipSortingUrl(request()->fullUrl(), request('sortorder'));
                    $element_id = '#sort_' . request('orderby');
                    $jsondata['dom_attributes'][] = array(
                        'selector' => $element_id,
                        'attr' => 'data-url',
                        'value' => $sort_url
                    );
                }
                //render the view and save to json

                $html = view($template, compact('data', 'headers'))->render();
                $jsondata['dom_html'][] = array(
                    'selector' => $dom_container,
                    'action' => $dom_action,
                    'value' => $html
                );

                //for embedded - change breadcrumb title
                $jsondata['dom_html'][] = [
                    'selector' => '.active-bread-crumb',
                    'action' => 'replace',
                    'value' => strtoupper(__('lang.roles')),
                ];
                
                //ajax response
                return response()->json($jsondata);
            } else {              
                $page['url'] = loadMoreButtonUrl($roles->currentPage() + 1, request('source'));                
                $page['loading_target'] = 'pm-td-container';
                $page['visibility_show_load_more'] = ($roles->currentPage() < $roles->lastPage()) ? true : false;                
                return view('ro::index', compact('page', 'roles', 'headers'))->render();
            }
        } catch (\Throwable | \Exception $th) {            
            return [
                'status'    => 403,
                'message'   => $th->getMessage()
            ];
        }
    }
}
