<?php

namespace App\Http\Controllers;

use App\Helpers\PageSettingHelper;
use App\Http\Requests\BidPackageManagement\CreateBidPackageRequest;
use App\Http\Requests\BidPackageManagement\UpdateBidPackageRequest;
use App\Http\Responses\BidPackage\CreateResponse;
use App\Http\Responses\BidPackage\DeleteResponse;
use App\Http\Responses\BidPackage\EditResponse;
use App\Http\Responses\BidPackage\IndexResponse;
use App\Http\Responses\BidPackage\StoreResponse;
use App\Http\Responses\BidPackage\UpdateResponse;
use App\Repositories\BidPackageRepository;
use Carbon\Carbon;

class BidPackage extends Controller
{
    protected BidPackageRepository $repository;

    public function __construct(BidPackageRepository $repository)
    {
        parent::__construct();
        $this->repository = $repository;
    }

    private function pageSettings($section = null)
    {
        $setting = PageSettingHelper::create('bid_package_management');

        $setting->setActiveMenu('mainmenu_category', 'submenu_category_bid_package_management');
        $setting->setAddButton('bpm_add_bid_package_management', 'bid-package');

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

    public function store(CreateBidPackageRequest $request)
    {
        try {
            $data = $request->validated();
            $data['created_by'] = user()->id;

            $this->repository->create($data);

            return new StoreResponse();
        } catch (\Throwable | \Exception $th) {
            return [
                'status' => false,
                'message' => $th->getMessage()
            ];
        }
    }

    public function edit($id)
    {
        $bidPackage = $this->repository
            ->withRelation()
            ->search($id)
            ->first();

        return new EditResponse(['data' => $bidPackage]);
    }

    public function update(UpdateBidPackageRequest $request, $id)
    {
        $bidPackage = $this->repository->search($id)->first();
        if (!$bidPackage) {
            return new UpdateResponse([
                'error' => 'Bid package not found',
            ]);
        }

        try {
            $data = $request->validated();
            $data['updated_by'] = auth()->user()->id;
            $data['updated_at'] = Carbon::now();

            $update = $bidPackage->update($data);
            if (!$update) {
                return new UpdateResponse([
                    'error' => 'Cannot update BID Package right now!',
                ]);
            }

            $query = $this->repository->search();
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
            return new DeleteResponse(['error' => 'Cannot delete BID Package right now!']);
        }

        return new DeleteResponse($this->repository->paginate());
    }
}
