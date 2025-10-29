<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectManagement\ProjectManagementRequest;
use App\Http\Responses\Common\CommonResponse;
use App\Http\Responses\ProjectManagement\CreateResponse;
use App\Http\Responses\ProjectManagement\DetailsResponse;
use App\Http\Responses\ProjectManagement\EditResponse;
use App\Http\Responses\ProjectManagement\IndexResponse;
use App\Http\Responses\ProjectManagement\StoreResponse;
use App\Http\Responses\ProjectManagement\UpdateResponse;
use App\Repositories\RoleRepository;
use App\Services\ProjectManagement\ProjectManagementInteface;
use Illuminate\Support\Facades\DB;

class ProjectManagementController extends Controller{       
    protected $statsrepo;
    protected $roles;
    protected $project_management_inteface;
    public function __construct(
        ProjectManagementInteface $project_management_inteface, 
        RoleRepository $roles,
    ) {
        parent::__construct();

        $this->middleware('auth');
        $this->project_management_inteface = $project_management_inteface;        
        $this->roles = $roles;
    }
    // Request $request
    public function index(){
        $params = [
            'type' => 'project_management',
            'status' => 'active',
        ];
        $data = $this->project_management_inteface->index($params);
        $data['template_ajax']          = 'pages/project_management/ajax';
        $data['template_table']         = 'pages/project_management/table';
        $data['template_default']       = 'pages/project_management/table';
        $data['dom_c_td_containers']    = '#team-td-container';
        $data['dom_c_wrapper']          = '#team-table-wrapper';
        $data['dom_c_embed_content']    = '#embed-content-container';
        $data['dom_action_append']      = 'append';
        $data['dom_action_replace']     = 'replace';
        $data['dom_action_re_width']    = 'relace-with';

        return new IndexResponse($data);
    }
    // Hiển thị modal tạo mới
    public function create(){
        $data = $this->project_management_inteface->create();
        return new CreateResponse($data);
    }
    public function details($id) {
        $data = $this->project_management_inteface->edit($id);
        return new DetailsResponse($data);
    }
    public function store(ProjectManagementRequest $request){
        try {
            $params = $request->all();                  
            $payload = $this->project_management_inteface->store($params);            
            return new StoreResponse($payload);
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
    public function destroy($id){
        $data = $this->project_management_inteface->delete($id);
        return new CommonResponse($data);
    }
    // Chỉnh sửa ngân hàng
    public function edit($id){                
        $data = $this->project_management_inteface->edit($id);
        return new EditResponse($data);
    }
    // Cập nhật thông tin ngân hàng/ kho bạc
    public function update(ProjectManagementRequest $request, $id){
        $params = $request->all();
        $response = $this->project_management_inteface->update($params, $id);
        return new UpdateResponse($response);
    }

    public function upload_file() {
        return $this->project_management_inteface->upload_file();
    }
}
