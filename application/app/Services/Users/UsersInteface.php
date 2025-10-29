<?php

namespace App\Services\Users;

interface UsersInteface
{       
    public function index();
    public function show($id);    
    public function create();
    public function store($params);
    public function edit($id);
    public function update($params, $id);    
    public function delete($id);
    public function upload_file();
}
