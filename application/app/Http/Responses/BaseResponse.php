<?php

namespace App\Http\Responses;

use App\Helpers\PaginateHelper;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;

abstract class BaseResponse implements Responsable
{
    protected mixed $payload;
    protected mixed $data;
    protected array $responseData = [];
    protected array $page = [];

    public function __construct($payload = [])
    {
        $this->payload = $payload;

        if (!empty($this->payload['data'])) {
            $this->data = $this->payload['data'];
        } else {
            $this->data = [];
        }

        if (!empty($this->payload['page'])) {
            $this->page = $this->payload['page'];
        }
    }

    public function getPayload($name, $default = null)
    {
        return $this->payload[$name] ?? $default;
    }

    public function send(): JsonResponse
    {
        return response()->json($this->responseData);
    }

    public function domVisibility($selector, $action): self
    {
        $this->responseData['dom_visibility'][] = [
            'selector' => $selector,
            'action' => $action,
        ];
        return $this;
    }

    public function closeModal($selector = '#commonModal'): self
    {
        return $this->domVisibility($selector, 'close-modal');
    }

    public function addNotification($mgs = '', $type = 'success'): self
    {
        $this->responseData['notification'] = [
            'type' => $type,
            'value' => __($mgs),
        ];
        return $this;
    }

    public function modifyDom($selector, $action, $value): self
    {
        $this->responseData['dom_html'][] = [
            'selector' => $selector,
            'action' => $action,
            'value' => $value,
        ];
        return $this;
    }

    public function replaceDom($selector, $value): self
    {
        return $this->modifyDom($selector, 'replace', $value);
    }

    public function prependDom($selector, $value): self
    {
        return $this->modifyDom($selector, 'prepend', $value);
    }

    public function replaceUrl($data): self
    {
        $this->responseData['replace_url'] = $data;
        return $this;
    }

    public function toTemplateDom($request, $params): array
    {
        switch (request('action')) {
            //typically from the loadmore button
            case 'load':
                $template = $params['template_ajax'];
                $dom_container = $params['dom_c_td_containers'];
                $dom_action = $params['dom_action_append'];
                break;

            //from the sorting links
            case 'sort':
                $template = $params['template_ajax'];
                $dom_container = $params['dom_c_td_containers'];
                $dom_action = $params['dom_action_replace'];
                break;

            //from search box or filter panel
            case 'search':
                $template = $params['template_table'];
                $dom_container = $params['dom_c_wrapper'];
                $dom_action = $params['dom_action_re_width'];
                break;

            //templates and dom - for ajax initial loading
            default:
                $template = $params['template_default'];
                $dom_container = $params['dom_c_embed_content'];
                $dom_action = $params['dom_action_replace'];
                break;
        }
        return [
            "template" => $template,
            "dom_container" => $dom_container,
            "dom_action" => $dom_action,
        ];
    }

    public function JsonData($data): array
    {
        $jsondata['dom_html'][] = array(
            'selector' => $data['commonModalBody'],
            'action' => $data['replace'],
            'value' => $data['html']
        );

        //show modal footer
        $jsondata['dom_visibility'][] = array(
            'selector' => $data['commonModalFooter'],
            'action' => $data['show'],
        );

        // POSTRUN FUNCTIONS------
        $jsondata['postrun_functions'][] = [
            'value' => $data['NXTeamCreate']
        ];
        return $jsondata;
    }

    public function response($request): array
    {
        foreach ($this->payload as $key => $value) {
            $$key = $value;
        }

        $data = [
            "commonModalBody" => $request['commonModalBody'],
            "replace" => $request['replace'],
            "commonModalFooter" => $request['commonModalFooter'],
            "show" => $request['show'],
            "NXTeamCreate" => $request['NXTeamCreate'],
            "html" => $request['html']
        ];

        return $this->JsonData($data);
    }

    protected function renderView($view, $data = []): string
    {
        try {
            return view($view, $data)->render();
        } catch (\Exception $ex) {
            return $ex->getMessage();
        }
    }

    protected function buildViewData($isWithPaginate = false): array
    {
        $result = [
            'payload' => $this->payload,
            'page' => $this->page,
            'data' => collect($this->data),
        ];

        if ($isWithPaginate) {
            $data = PaginateHelper::create($this->data);
            $result['data'] = collect($data->getItems());
            $result['paginate'] = $data->getPaginateHtml();
        }

        return $result;
    }

    abstract public function toResponse($request);
}
