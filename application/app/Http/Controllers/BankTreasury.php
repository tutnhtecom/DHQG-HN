<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\BankTreasury\BankTreasuryRequest;
use App\Http\Responses\BankTreasury\CreateResponse;
use App\Http\Responses\BankTreasury\EditResponse;
use App\Http\Responses\BankTreasury\IndexResponse;
use App\Http\Responses\BankTreasury\StoreResponse;
use App\Http\Responses\BankTreasury\UpdateResponse;
use App\Http\Responses\Common\CommonResponse;
use App\Repositories\BankTreasuryRepository;
use App\Repositories\RoleRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BankTreasury extends Controller
{
    protected $bank_treasury_repository;
    protected $statsrepo;
    protected $roles;
    public function __construct(
        BankTreasuryRepository $bank_treasury_repository,
        RoleRepository $roles,
    ) {
        parent::__construct();

        $this->middleware('auth');

        $this->bank_treasury_repository = $bank_treasury_repository;
        $this->roles = $roles;
    }
    // Request $request
    public function index()
    {
        request()->merge([
            'type' => 'bank_treasury',
            'status' => 'active',
        ]);
        $data = $this->bank_treasury_repository->search();
        $payload = [
            'page' => $this->pageSettings('bank_treasury'),
            'data' => $data,
        ];
        return new IndexResponse($payload);
    }

    private function pageSettings($section = '', $data = [])
    {
        $page = [
            'crumbs' => [
                __('lang.bank') . ' / ' .  __('lang.treasury')
            ],
            'crumbs_special_class'  => 'main-pages-crumbs',
            'page'                  => __('lang.bank') . ' / ' .  __('lang.treasury'),
            'no_results_message'    => __('lang.no_results_found'),
            'meta_title'            => __('lang.bank') . ' / ' .  __('lang.treasury'),
            'heading'               => __('lang.bank') . ' / ' .  __('lang.treasury'),
            'add_button_classes'    => '',
            'load_more_button_route' => __('lang.bank') . ' / ' .  __('lang.treasury'),
            'source'                => 'list',
            // 'dynamic_search_url'    => 'bank-treasury/search?source=' . request('source') . '&action=search',
            'mainmenu_category' => 'active',
            'submenu_category_bank_treasury' => 'active'
        ];

        $page += [
            'add_modal_title' => __('lang.add_bank_treasury'),
            'add_modal_create_url' => url('bank-treasury/create'),
            'add_modal_action_url' => url('bank-treasury'),
            'add_modal_action_ajax_class' => '',
            'add_modal_action_ajax_loading_target' => 'commonModalBody',
            'add_modal_action_method' => 'POST',
        ];

        //contracts list page
        if ($section == 'bank_treasury') {
            $page += [
                'meta_title' => __('lang.team_members'),
                'heading' => __('lang.team_members'),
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
                'create_type' => 'bank_treasury',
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
    public function store(BankTreasuryRequest $request)
    {
        try {            
            if (!runtimeTeamCreateAdminPermissions(request('role_id'))) {
                abort(403);
            }
            DB::beginTransaction();
            
            request()->merge(['type' => 'bank_treasury']);

            $data = [
                'unit_name'                         => $request->unit_name ?? '',
                'unit_code'                         => $request->unit_code ?? '',
                'unit_address'                      => $request->unit_address ?? '',
                'account_name'                      => $request->account_name ?? '',
                'account_number'                    => $request->account_number ?? '',
                'account_type'                      => $request->account_type ?? '',
                'currency_type'                     => $request->currency_type ?? '',
                'account_open_date'                 => $request->account_open_date ?? '',
                'bank_name'                         => $request->bank_name ?? '',
                'bank_branch'                       => $request->bank_branch ?? '',
                'bank_branch_address'               => $request->bank_branch_address ?? '',
                'representative_name'               => $request->representative_name ?? '',
                'representative_position'           => $request->representative_position ?? '',
                'representative_id_number'          => $request->representative_id_number ?? '',
                'representative_id_issue_date'      => $request->representative_id_issue_date ?? '',
                'representative_id_issue_place'     => $request->representative_id_issue_place ?? '',
                'authorized_name'                   => $request->authorized_name ?? '',
                'authorized_position'               => $request->authorized_position ?? '',
                'authorized_id_number'              => $request->authorized_id_number ?? '',
                'authorized_id_issue_date'          => $request->authorized_id_issue_date ?? '',
                'authorized_id_issue_place'         => $request->authorized_id_issue_place ?? '',
                'contact_phone'                     => $request->contact_phone ?? '',
                'contact_email'                     => $request->contact_email ?? '',
                'created_by'                        => auth()->user()->id ?? '',
                'created_at'                        => Carbon::now(),
            ];

            $bank_treasury_id = $this->bank_treasury_repository->create($data);
            DB::commit();
            $bank_treasury = $this->bank_treasury_repository->search($bank_treasury_id);
            $bank_treasury = $bank_treasury->all();
            $payload = ["data" => $bank_treasury];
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
        try {
            //get the user
            $bank_treasury = $this->bank_treasury_repository->search($id);
            $bank_treasury = $bank_treasury->first();

            $bank_treasury->deleted_at = Carbon::now();
            $bank_treasury->deleted_by = auth()->user()->id;
            $bank_treasury->save();

            $payload = [
                'type' => 'remove-basic',
                'element' => "#team_$id",
            ];

            //generate a response
            return new CommonResponse($payload);
        } catch (\Throwable | \Exception $th) {
            return [
                "status"    => false,
                "message"   => $th->getMessage()
            ];
        }
    }
    // Chỉnh sửa ngân hàng
    public function edit($id)
    {
        //get all team level roles
        $roles = $this->roles->allTeamRoles();

        //get the user
        $bank_treasury = $this->bank_treasury_repository->search($id)->first();
        //check permissions
        if (!runtimeTeamPermissionEdit($bank_treasury)) {
            abort(403);
        }

        //reponse payload
        $payload = [
            'page' => $this->pageSettings('edit'),
            'roles' => $roles,
            'data' => $bank_treasury,
        ];

        //process reponse
        return new EditResponse($payload);
    }
    // Cập nhật thông tin ngân hàng/ kho bạc
    public function update(BankTreasuryRequest $request, $id)
    {
        try {
            // Lấy dữ liệu bank            
            $bank_treasury = $this->bank_treasury_repository->search($id);
            $bank_treasury = $bank_treasury->first();
            //check permissions
            if (!runtimeTeamPermissionEdit($bank_treasury)) {
                abort(403);
            }

            $data = [
                'unit_name'                         => $request->unit_name ?? '',
                'unit_code'                         => $request->unit_code ?? '',
                'unit_address'                      => $request->unit_address ?? '',
                'account_name'                      => $request->account_name ?? '',
                'account_number'                    => $request->account_number ?? '',
                'account_type'                      => $request->account_type ?? '',
                'currency_type'                     => $request->currency_type ?? '',
                'account_open_date'                 => $request->account_open_date ?? '',
                'bank_name'                         => $request->bank_name ?? '',
                'bank_branch'                       => $request->bank_branch ?? '',
                'bank_branch_address'               => $request->bank_branch_address ?? '',
                'representative_name'               => $request->representative_name ?? '',
                'representative_position'           => $request->representative_position ?? '',
                'representative_id_number'          => $request->representative_id_number ?? '',
                'representative_id_issue_date'      => $request->representative_id_issue_date ?? '',
                'representative_id_issue_place'     => $request->representative_id_issue_place ?? '',
                'authorized_name'                   => $request->authorized_name ?? '',
                'authorized_position'               => $request->authorized_position ?? '',
                'authorized_id_number'              => $request->authorized_id_number ?? '',
                'authorized_id_issue_date'          => $request->authorized_id_issue_date ?? '',
                'authorized_id_issue_place'         => $request->authorized_id_issue_place ?? '',
                'contact_phone'                     => $request->contact_phone ?? '',
                'contact_email'                     => $request->contact_email ?? '',
                'created_by'                        => auth()->user()->id ?? '',
                'created_at'                        => Carbon::now(),
            ];
            $update = $bank_treasury->update($data);
            //update the user
            if (!$update) {
                abort(409);
            }

            $data = $this->bank_treasury_repository->search($id);
            $data = $data->all();
            $payload = ["data" => $data];

            //generate a response
            return new UpdateResponse($payload);
        } catch (\Throwable | \Exception $th) {
            return [
                'status'    => false,
                'message'   => $th->getMessage()
            ];
        }
    }
}
