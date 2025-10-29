<?php

namespace Database\Seeders;

use App\Models\SysRoles;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class SysRolesSeeder extends Seeder
{  
    public function run(): void
    {   
        $count = SysRoles::where('id', 1)->count();
        if ($count > 0) {
            return;
        }
        $data = [
            'id'          => 1,    
            'role_name'   => 'Administrator',
            'role_slug'   => Str::slug('Administrator'),
            'role_status' => 1,
            'created_by'  => 1,  // nếu có user admin ID=1
            'created_at'  => now(),
            'updated_at'  => now(),
        ];        
        SysRoles::insert($data);        
    }
}
