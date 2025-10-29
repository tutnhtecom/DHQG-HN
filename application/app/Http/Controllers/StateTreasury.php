<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StateTreasury\CreateStateTreasuryRequest;
use App\Http\Responses\Common\CommonResponse;
use App\Http\Responses\StateTreasury\CreateResponse;
use App\Http\Responses\StateTreasury\EditResponse;
use App\Http\Responses\StateTreasury\IndexResponse;
use App\Http\Responses\StateTreasury\StoreResponse;
use App\Http\Responses\StateTreasury\UpdateResponse;
use App\Repositories\RoleRepository;
use App\Repositories\StateTreasuryRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StateTreasury extends Controller
{
    protected $state_treasury_repository;
    protected $statsrepo;
    protected $roles;
    public function __construct(
        StateTreasuryRepository $state_treasury_repository,
        RoleRepository $roles,
    ) {
        parent::__construct();

        $this->middleware('auth');

        $this->state_treasury_repository = $state_treasury_repository;
        $this->roles = $roles;
    }
    // Request $request
    public function index()
    {
        request()->merge([
            'type' => 'state_treasury',
            'status' => 'active',
        ]);
        $data = $this->state_treasury_repository->search();
        $payload = [
            'page' => $this->pageSettings('state_treasury'),
            'data' => $data,
        ];
        return new IndexResponse($payload);
    }

    private function pageSettings($section = '', $data = [])
    {
        $page = [
            'crumbs' => [
                __('lang.state_treasury')
            ],
            'crumbs_special_class'  => 'main-pages-crumbs',
            'page'                  => __('lang.state_treasury'),
            'no_results_message'    => __('lang.no_results_found'),
            'meta_title'            => __('lang.state_treasury'),
            'heading'               => __('lang.state_treasury'),
            'add_button_classes'    => '',
            'dynamic_search_url'    => 'state-treasury/search?source=' . request('source') . '&action=search',
            'load_more_button_route' => __('lang.state_treasury'),
            'source'                => 'list',
            'mainmenu_category'     => 'active',
            'submenu_category_state_treasury' => 'active'
        ];

        $page += [
            'add_modal_title' => __('lang.add_state_treasury'),
            'add_modal_create_url' => url('state-treasury/create'),
            'add_modal_action_url' => url('state-treasury'),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        //contracts list page
        if ($section == 'state_treasury') {
            $page += [
                'meta_title' => __('lang.state_treasury'),
                'heading' => __('lang.state_treasury'),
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
                'create_type' => 'state_treasury',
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

    public function store(CreateStateTreasuryRequest $request)
    {
        try {
            //if this is creating an admin user - check permissions
            if (!runtimeTeamCreateAdminPermissions(request('role_id'))) {
                abort(403);
            }
            DB::beginTransaction();
            //set other data
            request()->merge(['type' => 'state_treasury']);

            $data = [
                'unit_name'                         => $request->unit_name ?? '',
                'unit_code'                         => $request->unit_code ?? '',
                'parent_agency'                     => $request->parent_agency ?? '',
                'contact_address'                   => $request->contact_address ?? '',
                'phone'                             => $request->phone ?? '',
                'email'                             => $request->email ?? '',
                'account_name'                      => $request->account_name ?? '',
                'account_number'                    => $request->account_number ?? '',
                'account_type'                      => $request->account_type ?? '',
                'currency_type'                     => $request->currency_type ?? '',
                'account_opened_at'                 => $request->account_opened_at ?? '',
                'treasury_name'                     => $request->treasury_name ?? '',
                'treasury_code'                     => $request->treasury_code ?? '',
                'treasury_address'                  => $request->treasury_address ?? '',
                'legal_representative_name'         => $request->legal_representative_name ?? '',
                'legal_representative_position'     => $request->legal_representative_position ?? '',
                'legal_representative_id'           => $request->legal_representative_id ?? '',
                'legal_representative_issued_date'  => $request->legal_representative_issued_date ?? '',
                'legal_representative_issued_place' => $request->legal_representative_issued_place ?? '',
                'authorized_person_name'            => $request->authorized_person_name ?? '',
                'authorized_person_position'        => $request->authorized_person_position ?? '',
                'authorized_person_id'              => $request->authorized_person_id ?? '',
                'authorized_person_issued_date'     => $request->authorized_person_issued_date ?? '',
                'authorized_person_issued_place'    => $request->authorized_person_issued_place ?? '',
                'contact_phone'                     => $request->contact_phone ?? '',
                'contact_email'                     => $request->contact_email ?? '',
                'created_at'                        => Carbon::now() ?? '',
                'created_by'                        => auth()->user()->id ?? '',
            ];
        
            $state_treasury_id = $this->state_treasury_repository->create($data);
            DB::commit();
            $state_treasury = $this->state_treasury_repository->search($state_treasury_id);
            $state_treasury = $state_treasury->all();
            $payload = ["data" => $state_treasury];            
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
           
            $state_treasury = $this->state_treasury_repository->search($id);
            $state_treasury = $state_treasury->first();

            //check permissions
            if (!runtimeTeamPermissionDelete($state_treasury)) {
                abort(403);
            }
            DB::beginTransaction();
            $state_treasury->deleted_at = Carbon::now();
            $state_treasury->deleted_by = auth()->user()->id;
            //save user
            $state_treasury->save();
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
    public function edit($id)
    {
        //get all team level roles
        $roles = $this->roles->allTeamRoles();

        //get the user
        $state_treasury = $this->state_treasury_repository->search($id)->first();
        //check permissions
        if (!runtimeTeamPermissionEdit($state_treasury)) {
            abort(403);
        }

        //reponse payload
        $payload = [
            'page'  => $this->pageSettings('edit'),
            'roles' => $roles,
            'data'  => $state_treasury,
        ];

        //process reponse
        return new EditResponse($payload);
    }
    // Cập nhật thông tin ngân hàng/ kho bạc
    public function update(CreateStateTreasuryRequest $request, $id){
        try {
            
            // Lấy dữ liệu bank            
            $state_treasury = $this->state_treasury_repository->search($id);
            $state_treasury = $state_treasury->first();
            //check permissions
            if (!runtimeTeamPermissionEdit($state_treasury)) {
                abort(403);
            }
            //validate the form            
            DB::beginTransaction();
            $data = [
                'unit_name'                         => $request->unit_name ?? '',
                'unit_code'                         => $request->unit_code ?? '',
                'parent_agency'                     => $request->parent_agency ?? '',
                'contact_address'                   => $request->contact_address ?? '',
                'phone'                             => $request->phone ?? '',
                'email'                             => $request->email ?? '',
                'account_name'                      => $request->account_name ?? '',
                'account_number'                    => $request->account_number ?? '',
                'account_type'                      => $request->account_type ?? '',
                'currency_type'                     => $request->currency_type ?? '',
                'account_opened_at'                 => $request->account_opened_at ?? '',
                'treasury_name'                     => $request->treasury_name ?? '',
                'treasury_code'                     => $request->treasury_code ?? '',
                'treasury_address'                  => $request->treasury_address ?? '',
                'legal_representative_name'         => $request->legal_representative_name ?? '',
                'legal_representative_position'     => $request->legal_representative_position ?? '',
                'legal_representative_id'           => $request->legal_representative_id ?? '',
                'legal_representative_issued_date'  => $request->legal_representative_issued_date ?? '',
                'legal_representative_issued_place' => $request->legal_representative_issued_place ?? '',
                'authorized_person_name'            => $request->authorized_person_name ?? '',
                'authorized_person_position'        => $request->authorized_person_position ?? '',
                'authorized_person_id'              => $request->authorized_person_id ?? '',
                'authorized_person_issued_date'     => $request->authorized_person_issued_date ?? '',
                'authorized_person_issued_place'    => $request->authorized_person_issued_place ?? '',
                'contact_phone'                     => $request->contact_phone ?? '',
                'contact_email'                     => $request->contact_email ?? '',
                'updated_at'                        => Carbon::now() ?? '',
                'updated_by'                        => auth()->user()->id ?? '',
            ];

            $update = $state_treasury->update($data);

            //update the user
            if (!$update) {
                abort(409);
            }
            DB::commit();
            $data = $this->state_treasury_repository->search($id);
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
