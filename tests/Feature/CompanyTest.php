<?php

use App\Models\Company;
use App\Models\User;

it('user can create company', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('companies.store'), [
        'name' => 'Test Company',
        'address' => '123 Test St',
        'industry' => 'Technology',
    ]);

    $response->assertRedirect(route('companies.index'));
    $this->assertDatabaseHas('companies', [
        'user_id' => $user->id,
        'name' => 'Test Company',
        'address' => '123 Test St',
        'industry' => 'Technology',
    ]);
});

it('user can view companies', function () {
    $user = User::factory()->create();
    Company::factory()->create(['user_id' => $user->id, 'name' => 'Test Company']);

    $response = $this->actingAs($user)->get(route('companies.index'));

    $response->assertStatus(200);
    $response->assertSee('Test Company');
});

it('user can update company', function () {
    $user = User::factory()->create();
    $company = Company::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->put(route('companies.update', $company), [
        'name' => 'Updated Company',
        'address' => '456 Updated St',
        'industry' => 'Finance',
    ]);

    $response->assertRedirect(route('companies.index'));
    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'name' => 'Updated Company',
        'address' => '456 Updated St',
        'industry' => 'Finance',
    ]);
});

it('user can delete company', function () {
    $user = User::factory()->create();
    $company = Company::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->delete(route('companies.destroy', $company));

    $response->assertRedirect(route('companies.index'));
    $this->assertSoftDeleted($company);
});

it('user can switch active company', function () {
    $user = User::factory()->create();
    $company1 = Company::factory()->create(['user_id' => $user->id]);
    $company2 = Company::factory()->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->post(route('companies.switch', $company2));

    $response->assertRedirect(route('companies.index'));
    $user->refresh();
    expect($user->active_company_id)->toBe($company2->id);
    $this->assertDatabaseHas('user_active_companies', [
        'user_id' => $user->id,
        'company_id' => $company2->id,
    ]);
});

it('user cannot access other users companies', function () {
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $company = Company::factory()->create(['user_id' => $user1->id]);

    $response = $this->actingAs($user2)->get(route('companies.edit', $company));

    $response->assertStatus(403);
});
