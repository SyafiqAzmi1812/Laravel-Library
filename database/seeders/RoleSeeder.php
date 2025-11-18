<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\RoleUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Password;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            [
            "name" => "admin",
            "email" => "admin@admin.com",
            "password" => bcrypt('admin'),
            ],
            [
            "name" => "member",
            "email" => "member@member.com",
            "password" => bcrypt('member')
            ]
        ];

        $users = User::insert($user);
        $role = [
            [
                "role_name" => "admin",
            ],
            [
                "role_name" => "member",
            ],
        ];

        Role::insert($role);

        // foreach($users as $user) {
        //     if($user->id == 1) {
        //         RoleUser::create([
        //             "user_id" => $user->id,
        //             "role_id" => $user->id
        //         ]);
        //     }
        //     if($user->id == 2) {
        //         RoleUser::create([
        //             "user_id" => $user->id,
        //             "role_id" => $user->id
        //         ]);
        //     }
        // }
    }
}
