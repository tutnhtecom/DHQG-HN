<?php

namespace App\Http\Controllers;

use App\Http\Requests\FundingSourcesRequest;
use App\Http\Responses\BankTreasury\UpdateResponse;
use App\Http\Responses\Common\CommonResponse;
use App\Http\Responses\FundingSources\CreateResponse;
use App\Http\Responses\FundingSources\EditResponse;
use App\Http\Responses\FundingSources\IndexResponse;
use App\Http\Responses\FundingSources\StoreResponse;
use App\Repositories\FundingSourcesRepository;
use App\Repositories\RoleRepository;
use App\Services\FundingSources\FundingSourcesInteface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FundingSources extends Controller{
    protected $funding_source_repository;
    protected $statsrepo;
    protected $roles;
    protected $fundingSourcesService;
    public function __construct(
        FundingSourcesInteface $fundingSourcesService,
        FundingSourcesRepository $funding_source_repository,
        RoleRepository $roles,
    ) {
        parent::__construct();

        $this->middleware('auth');
        $this->fundingSourcesService = $fundingSourcesService;
        $this->funding_source_repository = $funding_source_repository;
        $this->roles = $roles;
    }
    // Request $request
    public function index()
    {
        $params = [
            'type' => 'funding_source',
            'status' => 'active',
        ];
        $data = $this->fundingSourcesService->index($params);
        $data['template_ajax']          = 'pages/funding_sources/ajax';
        $data['template_ajax']          = 'pages/funding_sources/ajax';
        $data['template_table']         = 'pages/funding_sources/table';
        $data['template_default']       = 'pages/funding_sources/table';
        $data['dom_c_td_containers']    = '#team-td-container';
        $data['dom_c_wrapper']          = '#team-table-wrapper';
        $data['dom_c_embed_content']    = '#embed-content-container';
        $data['dom_action_append']      = 'append';
        $data['dom_action_replace']     = 'replace';
        $data['dom_action_re_width']    = 'relace-with';
        return new IndexResponse($data);
    }
    // Hiển thị modal tạo mới
    public function create()
    {
        $data = $this->fundingSourcesService->create();
        return new CreateResponse($data);
    }
    public function store(FundingSourcesRequest $request)
    {
        try {
            $params = $request->all();            
            $payload = $this->fundingSourcesService->store($params);
            return new StoreResponse($payload);
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
    public function destroy($id)
    {
        $data = $this->fundingSourcesService->delete($id);
        return new CommonResponse($data);
    }
    // Chỉnh sửa ngân hàng
    public function edit($id)
    {
        $data = $this->fundingSourcesService->edit($id);
        return new EditResponse($data);
    }
    // Cập nhật thông tin ngân hàng/ kho bạc
    public function update(Request $request, $id)
    {
        $params = $request->all();
        $response = $this->fundingSourcesService->update($params, $id);
        return new UpdateResponse($response);
    }

    public function upload_file() {        
        return $this->fundingSourcesService->upload_file();
    }
}
