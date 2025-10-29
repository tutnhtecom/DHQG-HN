<?php

namespace App\Http\Controllers;

use App\Http\Requests\RolesRequest;
use App\Http\Requests\UpdateRolesRequest;
use App\Http\Responses\Common\CommonResponse;
use App\Http\Responses\Roles\CreateResponse;
use App\Http\Responses\Roles\DestroyResponse;
use App\Http\Responses\Roles\EditResponse;
use App\Http\Responses\Roles\IndexResponse;
use App\Http\Responses\Roles\StoreResponse;
use App\Http\Responses\Roles\UpdateResponse;
use App\Services\Roles\RolesInteface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolesController extends Controller{
    protected $roles_inteface;
    public function __construct(RolesInteface $roles_inteface){
        parent::__construct();
        $this->roles_inteface = $roles_inteface;       
    }

    public function index(){        
        $params = [
            'type' => 'roles',
            'status' => 'active',
        ];        
        $data = $this->roles_inteface->index($params);        
        return new IndexResponse($data);
    }
    // Hiển thị modal tạo mới
    public function create(){
        $data = $this->roles_inteface->create();        
        return new CreateResponse($data);
    }
    
    public function store(RolesRequest $request){
        $params = $request->all();            
        $roles  = $this->roles_inteface->store($params);
        return new StoreResponse($roles);
    }
    public function destroy($id){        
        $data = $this->roles_inteface->delete($id);
        return new DestroyResponse($data);        
    }
    // Chỉnh sửa ngân hàng
    public function edit($id){                
        $data = $this->roles_inteface->edit($id);        
        return new EditResponse($data);
    }
    // Cập nhật thông tin ngân hàng/ kho bạc
    public function update(UpdateRolesRequest $request, $id){
        $params = $request->all();        
        $response = $this->roles_inteface->update($params, $id);        
        return new UpdateResponse($response);
    }

}
