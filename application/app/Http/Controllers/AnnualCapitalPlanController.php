<?php

namespace App\Http\Controllers;

use App\Helpers\PageSettingHelper;
use App\Http\Requests\AnnualCapitalPlan\CreateAnnualCapitalPlanRequest;
use App\Http\Requests\AnnualCapitalPlan\UpdateAnnualCapitalPlanRequest;
use App\Repositories\AnnualCapitalPlanRepository;
use App\Http\Responses\AnnualCapitalPlan\IndexResponse;
use App\Http\Responses\AnnualCapitalPlan\CreateResponse;
use App\Http\Responses\AnnualCapitalPlan\EditResponse;
use App\Http\Responses\AnnualCapitalPlan\StoreResponse;
use App\Http\Responses\AnnualCapitalPlan\UpdateResponse;
use App\Http\Responses\AnnualCapitalPlan\DeleteResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Carbon\Carbon;

class AnnualCapitalPlanController extends Controller
{
    protected AnnualCapitalPlanRepository $repository;

    public function __construct(AnnualCapitalPlanRepository $repository)
    {
        parent::__construct();
        $this->repository = $repository;
        $this->middleware('auth');
    }

    private function pageSettings($section = '')
    {
        $setting = PageSettingHelper::create('annual_capital_plan_management');
        $setting->setActiveMenu('mainmenu_planning_subsystem', 'submenu_category_ps_registration-of-annual-capital-plan');
        $setting->setAddButton('acp_register_annual_capital_plan_investment', '');

        $setting->set('add_modal_create_url', url('registration-of-annual-capital-plan/create'));
        $setting->set('add_modal_action_url', url('registration-of-annual-capital-plan/store'));

        if (!is_null($section)) {
            $setting->setSection($section);
        }

        return $setting->get();
    }

    public function index()
    {
        $data = $this->repository->withRelation()->listPaginate();
        $payload = [
            'page' => $this->pageSettings(),
            'data' => $data,
        ];
        return new IndexResponse($payload);
    }

    public function create()
    {
        $payload = [
            'page' => $this->pageSettings('create'),
        ];
        return new CreateResponse($payload);
    }

    public function store(CreateAnnualCapitalPlanRequest $request)
    {
        try {
            $attributes = $request->validated();

            $this->repository->create($attributes);

            return new StoreResponse();
        } catch (\Throwable | \Exception $th) {
            return new StoreResponse([
                'error' => $th->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        $data = $this->repository
            ->withRelation()
            ->search($id)
            ->first();

        if (!$data) {
            throw new ModelNotFoundException('Annual capital plan not found.');
        }

        $payload = [
            'data' => $data
        ];

        return new EditResponse($payload);
    }

    public function update(UpdateAnnualCapitalPlanRequest $request, $id)
    {
        $plan = $this->repository->search($id)->first();
        if (!$plan) {
            return new UpdateResponse([
                'error' => 'Annual capital plan not found',
            ]);
        }

        try {
            $data = $request->validated();

            $update = $this->repository->update($id, $data);
            if (!$update) {
                return new UpdateResponse([
                    'error' => 'Cannot update annual capital plan right now!',
                ]);
            }

            $query = $this->repository->withRelation()->search();
            $payload = $this->repository->paginate($query);

            return new UpdateResponse($payload);
        } catch (\Throwable $th) {
            return new UpdateResponse([
                'error' => $th->getMessage(),
            ]);
        }
    }

    public function destroy($id)
    {
        $status = $this->repository->delete($id);

        if (!$status) {
            return new DeleteResponse(['error' => 'Cannot delete Annual capital plan right now!']);
        }

        return new DeleteResponse($this->repository->paginate());
    }
}