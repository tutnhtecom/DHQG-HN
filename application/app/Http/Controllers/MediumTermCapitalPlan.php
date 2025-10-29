<?php

namespace App\Http\Controllers;

use App\Helpers\PageSettingHelper;
use App\Http\Responses\BidPackage\IndexResponse;
use App\Repositories\MidTermInvestmentPlansRepository;

class MediumTermCapitalPlan extends Controller
{
    private MidTermInvestmentPlansRepository $repository;

    public function __construct(MidTermInvestmentPlansRepository $repository)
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
        $data = $this->repository->search()->get();
        $payload = [
            'page' => $this->pageSettings(),
            'data' => $data,
        ];
        return new IndexResponse($payload);
    }
}
