<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Responses\Common\CommonResponse;
use App\Http\Responses\ProjectOwner\CreateResponse;
use App\Http\Responses\ProjectOwner\EditResponse;
use App\Http\Responses\ProjectOwner\IndexResponse;
use App\Http\Responses\ProjectOwner\StoreResponse;
use App\Http\Responses\ProjectOwner\UpdateResponse;
use App\Repositories\ProjectOwnerRepository;
use App\Repositories\RoleRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectOwner extends Controller{
    protected $project_owner_repository;
    protected $statsrepo;
    protected $roles;
    public function __construct(
        ProjectOwnerRepository  $project_owner_repository,
        RoleRepository $roles,
    ) {
        parent::__construct();

        $this->middleware('auth');

        $this->project_owner_repository = $project_owner_repository;
        $this->roles = $roles;
    }
    // Request $request
    public function index()
    {   
        request()->merge([
            'type' => 'project_owner',
            'status' => 'active',
        ]);
        $data = $this->project_owner_repository->search();
        $payload = [
            'page' => $this->pageSettings('project_owner'),
            'data' => $data,
        ];        
        return new IndexResponse($payload);
    }

    private function pageSettings($section = '', $data = [])
    {
        $page = [
            'crumbs' => [
                __('lang.project_owner')
            ],
            'crumbs_special_class'              => 'main-pages-crumbs',
            'page'                              => __('lang.project_owner'),
            'no_results_message'                => __('lang.no_results_found'),
            'meta_title'                        => __('lang.project_owner'),
            'heading'                           => __('lang.project_owner'),            
            'add_button_classes'                => '',
            'dynamic_search_url'                => 'project-owner/search?source=' . request('source') . '&action=search',
            'load_more_button_route'            => __('lang.project_owner'),
            'source'                            => 'list',

        ];

        $page += [
            'add_modal_title' => __('lang.add_project_owner'),
            'add_modal_create_url' => url('project-owner/create'),
            'add_modal_action_url' => url('project-owner'),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        //contracts list page
        if ($section == 'project_owner') {
            $page += [
                'meta_title' => __('lang.project_owner'),
                'heading' => __('lang.project_owner'),
            ];
            if (request('source') == 'ext') {
                $page += [
                    'list_page_actions_size' => 'col-lg-12',
                ];
            }
            return $page;
        }

        //create new resource
        if ($section == 'create') {
            $page += [
                'section' => 'create',
                'create_type' => 'project_owner',
            ];
            return $page;
        }

        //edit new resource
        if ($section == 'edit') {
            $page += [
                'section' => 'edit',
            ];
            return $page;
        }

        //ext page settings
        if ($section == 'ext') {

            $page += [
                'list_page_actions_size' => 'col-lg-12',
            ];
            return $page;
        }
        return $page;
    }
    // Hiển thị modal tạo mới
    public function create()
    {
        //get all team level roles
        $roles = $this->roles->allTeamRoles();

        //reponse payload
        $payload = [
            'page' => $this->pageSettings('create'),
            'roles' => $roles,
        ];

        //show the form
        return new CreateResponse($payload);
    }

    public function store(Request $request)
    {
        try {            
            //if this is creating an admin user - check permissions
            if (!runtimeTeamCreateAdminPermissions(request('role_id'))) {
                abort(403);
            }
            DB::beginTransaction();

            //set other data
            request()->merge(['type' => 'project_owner']);

            $data = [
                'investor_name'             => $request->investor_name ?? '',
                'investor_type'             => $request->investor_type ?? '',
                'business_code'             => $request->business_code ?? '',
                'head_office_address'       => $request->head_office_address ?? '',
                'contact_phone'             => $request->contact_phone ?? '',
                'contact_email'             => $request->contact_email ?? '',
                'legal_documents'           => $request->legal_documents ?? '',
                'equity_capital'            => $request->equity_capital ?? '',
                'capital_mobilization_plan' => $request->capital_mobilization_plan ?? '',
                'financial_documents'       => $request->financial_documents ?? '',
                'similar_projects_count'    => $request->similar_projects_count ?? '',
                'experience_description'    => $request->experience_description ?? '',
                'experience_documents'      => $request->experience_documents ?? '',              
                'created_at'                => Carbon::now() ?? '',
                'created_by'                => auth()->user()->id ?? '',
            ];            
            $project_owner_id = $this->project_owner_repository->create($data);
            DB::commit();
            $project_owner = $this->project_owner_repository->search($project_owner_id);
            $project_owner = $project_owner->all();
            $payload = ["data" => $project_owner];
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
        try {            
            $project_owner = $this->project_owner_repository->search($id);
            $project_owner = $project_owner->first();

            //check permissions
            if (!runtimeTeamPermissionDelete($project_owner)) {
                abort(403);
            }
            DB::beginTransaction();
            $project_owner->deleted_at = Carbon::now();
            $project_owner->deleted_by = auth()->user()->id;
            //save user
            $project_owner->save();
            DB::commit();

            //reponse payload
            $payload = [
                'type' => 'remove-basic',
                'element' => "#team_$id",
            ];
            return new CommonResponse($payload);
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
    // Chỉnh sửa ngân hàng
    public function edit($id){
        //get all team level roles
        $roles = $this->roles->allTeamRoles();

        //get the user
        $project_owner = $this->project_owner_repository->search($id)->first();
        // dd($project_owner);
        // var_dump($project_owner);
        // die('1111');
        //check permissions
        if (!runtimeTeamPermissionEdit($project_owner)) {
            abort(403);
        }

        //reponse payload
        $payload = [
            'page'  => $this->pageSettings('edit'),
            'roles' => $roles,
            'data'  => $project_owner,
        ];

        //process reponse
        return new EditResponse($payload);
    }
    // Cập nhật thông tin ngân hàng/ kho bạc
    public function update(Request $request, $id){
        try {            
            // Lấy dữ liệu bank            
            $project_owner = $this->project_owner_repository->search($id);
            $project_owner = $project_owner->first();
            //check permissions
            // if (!runtimeTeamPermissionEdit($project_owner)) {
            //     abort(403);
            // }
            //validate the form            
            DB::beginTransaction();
            $data = [
                'investor_name'             => $request->investor_name ?? '',
                'investor_type'             => $request->investor_type ?? '',
                'business_code'             => $request->business_code ?? '',
                'head_office_address'       => $request->head_office_address ?? '',
                'contact_phone'             => $request->contact_phone ?? '',
                'contact_email'             => $request->contact_email ?? '',
                'legal_documents'           => $request->legal_documents ?? '',
                'equity_capital'            => $request->equity_capital ?? '',
                'capital_mobilization_plan' => $request->capital_mobilization_plan ?? '',
                'financial_documents'       => $request->financial_documents ?? '',
                'similar_projects_count'    => $request->similar_projects_count ?? '',
                'experience_description'    => $request->experience_description ?? '',
                'experience_documents'      => $request->experience_documents ?? '',              
                'created_at'                => Carbon::now() ?? '',
                'created_by'                => auth()->user()->id ?? '',
            ];
            
            $update = $project_owner->update($data);
            //update the user
            if (!$update) {
                abort(409);
            }
            DB::commit();
            $data = $this->project_owner_repository->search($id);
            $data = $data->all();
            $payload = ["data" => $data];

            //generate a response            
            return new UpdateResponse($payload);
        } catch (\Throwable | \Exception $th) {
            DB::rollBack();
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
}
