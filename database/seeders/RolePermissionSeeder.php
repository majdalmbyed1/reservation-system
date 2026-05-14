<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $tables = [
            'users',
            'movies',
            'cinemas',
            'agents',
            'accounts',
            'movie_statuses',
            'snack_types',
            'theatres',
            'seats',
            'bookings',
            'tickets',
            'snacks',
            'genres',
            'showing_times'
        ];
        foreach ($tables as $table) {
            DB::table($table)->delete();
        };

        $role_admin = Role::create(['name' => 'admin']);
        $role_employee = Role::create(['name' => 'employee']);
        $role_vendor = Role::create(['name' => 'vendor']);
        $role_agent = Role::create(['name' => 'agent']);
        $role_user = Role::create(['name' => 'user']);


        $permission_add_movies = Permission::create(['name' => 'add movies']);
        $permission_update_movies = Permission::create(['name' => 'update movies']);
        $permission_view_movies = Permission::create(['name' => 'view movies']);
        $permission_delete_movies = Permission::create(['name' => 'delete movies']);

        $permission_add_users = Permission::create(['name' => 'add users']);
        $permission_update_users = Permission::create(['name' => 'update users']);
        $permission_view_users = Permission::create(['name' => 'view users']);
        $permission_delete_users = Permission::create(['name' => 'delete users']);

        $permission_add_user = Permission::create(['name' => 'add user']);
        $permission_update_user = Permission::create(['name' => 'update user']);
        $permission_view_user = Permission::create(['name' => 'view user']);
        $permission_delete_user = Permission::create(['name' => 'delete user']);

        $permission_add_snacks = Permission::create(['name' => 'add snacks']);
        $permission_update_snacks = Permission::create(['name' => 'update snacks']);
        $permission_view_snacks = Permission::create(['name' => 'view snacks']);
        $permission_delete_snacks = Permission::create(['name' => 'delete snacks']);


        $role_admin->givePermissionTo([
            $permission_add_movies,
            $permission_update_movies,
            $permission_view_movies,
            $permission_delete_movies,
            $permission_add_users,
            $permission_update_users,
            $permission_view_users,
            $permission_delete_users,
            $permission_add_user,
            $permission_update_user,
            $permission_view_user,
            $permission_delete_user,
            $permission_add_snacks,
            $permission_update_snacks,
            $permission_delete_snacks,
            $permission_view_snacks
        ]);

        $role_employee->givePermissionTo([
            $permission_add_movies,
            $permission_update_movies,
            $permission_view_movies,
            $permission_delete_movies,
        ]);

        $role_vendor->givePermissionTo([
            $permission_add_snacks,
            $permission_update_snacks,
            $permission_view_snacks,
            $permission_delete_snacks,
        ]);
        $role_agent->givePermissionTo($permission_update_users);


        $role_user->givePermissionTo([
            $permission_update_user,
            $permission_view_user,
            $permission_delete_user
        ]);

        User::create([
            'id' => User::firstWhere('id', '1'),
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'password' => 'admin_password',
            'remember_token' => Str::random(10),
            'phone_number' => '123456789'
        ])->assignRole('admin');

        User::create([
            'id' => User::firstWhere('id', '2'),
            'name' => 'employee',
            'email' => 'employee@gmail.com',
            'email_verified_at' => now(),
            'password' => 'employee_password',
            'remember_token' => Str::random(10),
            'phone_number' => '123456789'
        ])->assignRole('employee');

        User::create([
            'id' => User::firstWhere('id', '3'),
            'name' => 'vendor',
            'email' => 'vendor@gmail.com',
            'email_verified_at' => now(),
            'password' => 'vendor_password',
            'remember_token' => Str::random(10),
            'phone_number' => '123456789'
        ])->assignRole('vendor');

        User::create([
            'id' => User::firstWhere('id', '4'),
            'name' => 'agent',
            'email' => 'agent@gmail.com',
            'email_verified_at' => now(),
            'password' => 'agent_password',
            'remember_token' => Str::random(10),
            'phone_number' => '123456789'
        ])->assignRole('agent');

        User::create([
            'id' => User::firstWhere('id', '5'),
            'name' => 'user',
            'email' => 'user@gmail.com',
            'email_verified_at' => now(),
            'password' => 'user_password',
            'remember_token' => Str::random(10),
            'phone_number' => '123456789'
        ])->assignRole('user');
    }
}
