<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenditureItem\ExpenditureItemRequest;
use Carbon\Carbon;
use App\Http\Responses\ExpenditureItem\{
    IndexResponse,
    CreateResponse,
    EditResponse,
    StoreResponse,
    UpdateResponse
};
use App\Http\Responses\Common\CommonResponse;
use App\Repositories\ExpenditureItemRepository;
use App\Repositories\ProjectOwnerRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ExpenditureItems extends Controller
{
    protected $repository;
    protected $projectOwnerRepo;

    public function __construct(ExpenditureItemRepository $repository, ProjectOwnerRepository $projectOwnerRepo)
    {
        parent::__construct();
        $this->middleware('auth');
        $this->repository = $repository;
        $this->projectOwnerRepo = $projectOwnerRepo;
    }

    public function index()
    {
        try {
            $data = $this->repository->search();

            $investors = DB::table('project_owner')->pluck('investor_name', 'id')->toArray();
            $contractors = DB::table('bid_package_management')->pluck('name', 'id')->toArray();
            $projects = DB::table('project_management')->pluck('project_name', 'id')->toArray();

            foreach ($data as $item) {
                $item->investor_name = $investors[$item->investor_id] ?? null;
                $item->contractor_name = $contractors[$item->contractor_id] ?? null;
                $item->project_name = $projects[$item->project_id] ?? null;
            }

            $page = [
                'heading' => __('lang.expenditure_item'),
                'crumbs' => [__('lang.expenditure_item')],
                'crumbs_special_class' => 'main-pages-crumbs',
                'page' => __('lang.expenditure_item'),
                'no_results_message' => __('lang.no_results_found'),
                'no_results_sub_message' => __('lang.try_another_search'),
                'add_button_classes' => '',
                'add_modal_title' => __('lang.add_expenditure_item'),
                'add_modal_create_url' => url('expenditure-item/create'),
                'add_modal_action_url' => url('expenditure-item'),
                'add_modal_action_method' => 'POST',
                'add_modal_size' => 'modal-lg',
                'add_modal_action_ajax_loading_target' => 'team-td-container',
                'add_modal_action_ajax_class' => 'js-ajax-ux-request',
                'add_modal_save_button_class' => '',
                'mainmenu_category' => 'active',
                'submenu_category_expenditure_item' => 'active',
            ];

            $payload = [
                'page' => $page,
                'data' => $data,
                'template_ajax' => 'pages/expenditure_item/ajax',
                'template_table' => 'pages/expenditure_item/table',
                'template_default' => 'pages/expenditure_item/table',
                'dom_c_td_containers' => '#team-td-container',
                'dom_c_wrapper' => '#team-table-wrapper',
                'dom_action_append' => 'append',
                'dom_action_replace' => 'replace',
            ];

            return new IndexResponse($payload);

        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()], 403);
        }
    }

    public function create()
    {
        $investors = DB::table('project_owner')->whereNull('deleted_at')->pluck('investor_name', 'id')->toArray();
        $projects = DB::table('project_management')->whereNull('deleted_at')->pluck('creator_name', 'id')->toArray();
        $contractors = DB::table('bid_package_management')->whereNull('deleted_at')->pluck('name', 'id')->toArray();

        $payload = [
            'investors' => $investors,
            'projects' => $projects,
            'contractors' => $contractors,
        ];

        return new CreateResponse($payload);
    }

    public function upload_file(Request $request)
    {
        if (!$request->hasFile('file')) {
            return $this->error('Không tìm thấy file upload');
        }
        try {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('files', $filename, 'public');

            return $this->success(
                ['filename' => $filename, 'file_path' => 'storage/' . $path],
                'Upload file thành công'
            );
        } catch (\Throwable $e) {
            return $this->error($e->getMessage(), 500);
        }
    }


    public function store(ExpenditureItemRequest $request)
    {
        try {
            $data = $request->validated();

            $data['upload_file_urls'] = $request->input('upload_file_url_', []);
            $data['proof_file_urls'] = $request->input('proof_file_url_', []);

            $item = $this->repository->create($data);
            $payload = ['data' => collect([$item])];

            return new StoreResponse($payload);

        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }

    public function edit($id)
    {
        $data = $this->repository->find($id);

        $investors = DB::table('project_owner')->whereNull('deleted_at')->pluck('investor_name', 'id')->toArray();
        $projects = DB::table('project_management')->whereNull('deleted_at')->pluck('creator_name', 'id')->toArray();
        $contractors = DB::table('bid_package_management')->whereNull('deleted_at')->pluck('name', 'id')->toArray();

        $payload = [
            'data' => $data,
            'investors' => $investors,
            'projects' => $projects,
            'contractors' => $contractors,
        ];

        return new EditResponse($payload);
    }

    public function update(ExpenditureItemRequest $request, $id)
    {
        try {
            $data = $request->validated();
            $data['keep_file_ids'] = $request->input('keep_file_ids', []);
            $data['keep_proof_ids'] = $request->input('keep_proof_ids', []);

            $data['upload_file_urls'] = $request->input('upload_file_urls', []);
            $data['proof_file_urls'] = $request->input('proof_file_urls', []);

            $item = $this->repository->update($id, $data);

            return new UpdateResponse(['data' => $item]);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $expenditure = $this->repository->find($id);
            $expenditure->deleted_at = Carbon::now();
            $expenditure->deleted_by = Auth::id();
            $expenditure->save();

            $payload = [
                'type' => 'remove-basic',
                'element' => "#expenditure_item_$id",
            ];

            return new CommonResponse($payload);
        } catch (\Throwable $th) {
            return response()->json(['status' => false, 'message' => $th->getMessage()]);
        }
    }
}
