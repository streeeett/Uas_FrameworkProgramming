<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permission = ['lihat-data', 'tambah-data', 'ubah-data', 'hapus-data'];
        foreach($permission as $p){
            Permission::firstOrCreate(['name'=>$p]);
        }

        $roleAdmin = Role::firstOrCreate(['name'=>'admin']);
        $roleAdmin->syncPermissions($permission);

        $roleMahasiswa = Role::firstOrCreate(['name'=>'mahasiswa']);
        $roleMahasiswa->syncPermissions('lihat-data');

        User::firstOrCreate(['email' => 'admin@test.gmail'], ['name' => 'admin1'], ['password' => 'password'])->syncRoles(['admin']);
        User::firstOrCreate(['email' => 'mahasiswa@test.gmail'], ['name' => 'mahasiswa1'], ['password' => 'password'])->syncRoles(['mahasiswa']);
    }
}
