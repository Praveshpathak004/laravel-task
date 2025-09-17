<?php

use App\Models\Company;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('api user can create company', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user);

    $response = $this->postJson('/api/companies', [
        'name' => 'API Company',
        'address' => '789 API St',
        'industry' => 'Software',
    ]);

    $response->assertStatus(201);
    $this->assertDatabaseHas('companies', [
        'user_id' => $user->id,
        'name' => 'API Company',
    ]);
});

it('api user can get companies', function () {
    $user = User::factory()->create();
    $company = Company::factory()->create(['user_id' => $user->id]);
    $user->update(['active_company_id' => $company->id]);
    Sanctum::actingAs($user);

    $response = $this->getJson('/api/companies');

    $response->assertStatus(200);
    $response->assertJsonCount(1);
});

it('api user can switch active company', function () {
    $user = User::factory()->create();
    $company = Company::factory()->create(['user_id' => $user->id]);
    Sanctum::actingAs($user);

    $response = $this->postJson("/api/companies/{$company->id}/switch");

    $response->assertStatus(200);
    $user->refresh();
    expect($user->active_company_id)->toBe($company->id);
    $this->assertDatabaseHas('user_active_companies', [
        'user_id' => $user->id,
        'company_id' => $company->id,
    ]);
});

it('api user can get active company', function () {
    $user = User::factory()->create();
    $company = Company::factory()->create(['user_id' => $user->id]);
    $user->update(['active_company_id' => $company->id]);
    Sanctum::actingAs($user);

    $response = $this->getJson('/api/active-company');

    $response->assertStatus(200);
    $response->assertJson([
        'id' => $company->id,
        'name' => $company->name,
    ]);
});

it('api user cannot access other users companies', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $company = Company::factory()->create(['user_id' => $user1->id]);
    Sanctum::actingAs($user2);

    $response = $this->getJson("/api/companies/{$company->id}");

    $response->assertStatus(403);
});

it('api requires authentication', function () {
    $response = $this->getJson('/api/companies');

    $response->assertStatus(401);
});
