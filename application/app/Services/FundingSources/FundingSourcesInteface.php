<?php

namespace App\Services\FundingSources;

interface FundingSourcesInteface
{       
    public function index($params);    
    public function create();
    public function store($params);
    public function edit($id);
    public function update($params, $id);    
    public function delete($id);
    public function upload_file();
}
