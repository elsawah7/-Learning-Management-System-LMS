<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestUserRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-user-role';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $user = \App\Models\User::where('email', 'admin@example.com')->first();
        $this->info('User role: ' . $user->role);
        $this->info('isAdmin: ' . ($user->isAdmin() ? 'true' : 'false'));
    }
}
