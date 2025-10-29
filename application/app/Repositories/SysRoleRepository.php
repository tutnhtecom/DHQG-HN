<?php

/** --------------------------------------------------------------------------------
 * This repository class manages all the data absctration for roles
 *
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Repositories;

use App\Models\SysPermissions;
use App\Models\SysRoles;
use Log;

class SysRoleRepository{
    protected $roles;
    protected $sys_permissions;
    public function __construct(
        SysRoles $roles,
        SysPermissions $sys_permissions
    ){
        $this->roles = $roles;
        $this->sys_permissions = $sys_permissions;
    }

    public function allTeamRoles(){
        return $this->roles->All()->whereNotIn('role_name', 'Client');
    }

    public function search($params = null, $id = null){
        
        $roles = $this->roles->newQuery();

        if (isset($id) && is_numeric($id)) {            
            $roles->where('id', $id);
        }
        if(isset($params) && count($params) > 0 && $params != null) {
            if(isset($params['role_name'])) {
                $roles->where('role_name', 'LIKE', '%'.$params['role_name'].'%');
            }
            if(isset($params['role_slug'])) {
                $roles->where('role_slug', '%'.$params['role_slug'].'%');
            }
    
            if(isset($params['role_status'])) {
                $roles->where('role_status', '%'.$params['role_status'].'%');
            }
        } 
        $roles->orderBy('role_name', 'asc');
        
        return $roles;
    }
    public function create($data){
        //save new user
        $role = new $this->roles;        
        $role->role_name   = $data['role_name'];
        $role->role_slug   = $data['role_slug'];
        $role->role_status = $data['role_status'];
        $role->created_by  = $data['created_by'];
        //save and return id
        if ($role->save()) {
            return $role->id;
        } else {
            return false;
        }
    }
    public function update($data, $id){
        $role = $this->roles->find($id); 
        if (!isset($role->id)) {
            return;
        }
        $role->role_name   = $data['role_name'] ?? '';
        $role->role_slug   = $data['role_slug'] ?? '';
        $role->role_status = $data['role_status'] ?? '';
        $role->updated_by  = $data['updated_by'] ?? '';        
        //save and return id
        if ($role->save()) {            
            return $role;
        } else {            
            return false;
        }
    }
    public function delete($id){
        //Xoá phần quyền trước
        $this->delete_permissions($id);        
        // Xoá vai trò
        $delete = $this->search(null, $id)->delete();        
        $status = false;
        if($delete > 0) {
            $status = true;
        }
        return $status;
    }    
    public function filter($id = null){
        
        $roles = $this->roles->newQuery();

        if (isset($id) && is_numeric($id)) {            
            $roles->where('id', $id);
        }
        
        $roles->orderBy('role_name', 'asc');
        
        return $roles;
    }
    private function delete_permissions($sys_roles_id) {
        $model = $this->sys_permissions->where('sys_roles_id', $sys_roles_id)->delete();        
        return $model;
    }
}
