<?php

namespace App\Http\Controllers;

use App\Helpers\PageSettingHelper;
use App\Http\Responses\NationalTargetProgram\CreateResponse;
use App\Http\Responses\NationalTargetProgram\IndexResponse;
use Illuminate\Http\Request;

class NationalTargetProgram extends Controller
{
    private function pageSettings()
    {
        $setting = PageSettingHelper::create('national_target_program');

        $setting->setActiveMenu('mainmenu_category', 'submenu_category_national_target_program');
        $setting->setAddButton('ntp_add', 'national-target-program');

        return $setting->get();
    }

    public function index()
    {
        $payload = [
            'page' => $this->pageSettings(),
            'data' => [],
        ];
        return new IndexResponse($payload);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $payload = [
            'page' => $this->pageSettings(),
        ];
        return new CreateResponse($payload);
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
