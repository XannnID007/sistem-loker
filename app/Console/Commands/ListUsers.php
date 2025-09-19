<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ListUsers extends Command
{
    protected $signature = 'users:list';
    protected $description = 'List all users with basic information';

    public function handle()
    {
        $users = User::all(['id', 'name', 'email', 'role']);
        
        $this->info("=== ALL USERS ===");
        $this->table(
            ['ID', 'Name', 'Email', 'Role'],
            $users->map(function($user) {
                return [$user->id, $user->name, $user->email, $user->role];
            })
        );
    }
}
