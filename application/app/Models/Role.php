<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Exception;

class Role extends Model {
    
    protected $primaryKey = 'role_id';
    protected $dateFormat = 'Y-m-d H:i:s';
    protected $guarded = ['role_id'];
    const CREATED_AT = 'role_created';
    const UPDATED_AT = 'role_updated';
    protected $table = "roles";

    public function getTeamRoles() {
        return strtolower($this->role->role_name);
    }

    public function users() {
        return $this->hasMany('App\Models\User', 'role_id', 'role_id');
    }
    protected function getModuleAttribute() {
        //return none for user not logged in
        if (!auth()->check()) {
            return 'none';
        }

        try {
            // Decode the JSON or return an empty array if null
            $modules = json_decode($this->attributes['modules'] ?? '[]', true);

            // Transform module permissions into a key-value array
            $permissions = [];
            foreach ($modules as $module) {
                $key = str_replace(' ', '_', strtolower($module['module_name']));
                $permissions[$key] = strtolower($module['module_permission']);
            }

            // Return an anonymous class with dynamic property handling
            return new class($permissions) {
                protected $permissions;

                public function __construct(array $permissions) {
                    $this->permissions = $permissions;
                }

                public function __get($key) {
                    // Return the permission if it exists, otherwise return 'none'
                    return $this->permissions[$key] ?? 'none';
                }
            };
        } catch (Exception $e) {
            // Return an empty anonymous class if there's any error
            return new class {
                public function __get($key) {
                    return 'none';
                }
            };
        }
    }
}
