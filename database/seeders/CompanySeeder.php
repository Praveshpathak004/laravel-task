<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        // Create companies for existing users
        User::all()->each(function ($user) {
            Company::factory()->create([
                'user_id' => $user->id,
            ]);

            // Set the first company as active for each user
            if (!$user->active_company_id) {
                $user->update(['active_company_id' => $user->companies->first()->id]);
            }
        });
    }
}
