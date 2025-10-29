<?php

namespace App\Http\Controllers;

use App\Helpers\PageSettingHelper;
use App\Http\Responses\Supplier\SupplierCreateResponse;
use App\Http\Responses\Supplier\SupplierIndexResponse;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private function pageSettings()
    {
        $setting = PageSettingHelper::create('supplier_management');

        $setting->setActiveMenu('mainmenu_category', 'submenu_category_supplier_management');
        $setting->setAddButton('supp_add_new', 'supplier-management');

        return $setting;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return new SupplierIndexResponse([
            'page' => $this->pageSettings()->get(),
            'data' => [],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return new SupplierCreateResponse([
            'page' => $this->pageSettings()->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
