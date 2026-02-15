<?php

use App\Models\Package\Package;
use App\Models\Package\PackageRegistration;
use App\Models\Package\PackageRegistrationLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\PermissionSeeder::class);
    $this->user = User::factory()->create();
    $this->user->assignRole('owner');
    $this->token = $this->user->createToken('test')->plainTextToken;
    $this->package = Package::factory()->create(['max_users' => 10, 'max_campaigns' => 5]);
    $this->registration = PackageRegistration::factory()->create([
        'package_id' => $this->package->id,
        'used_users' => 0,
        'used_campaigns' => 0,
    ]);
});

it('lists registration logs with optional filter by package_registration_id', function () {
    PackageRegistrationLog::factory()->count(2)->create(['package_registration_id' => $this->registration->id]);

    $response = $this->getJson('/api/v1/package/registration-logs?package_registration_id='.$this->registration->id, [
        'Authorization' => 'Bearer '.$this->token,
    ]);

    $response->assertOk();
    $response->assertJsonStructure(['data']);
    expect($response->json('data.data'))->toHaveCount(2);
});

it('shows a single registration log', function () {
    $log = PackageRegistrationLog::factory()->create([
        'package_registration_id' => $this->registration->id,
        'limit_users' => 10,
        'limit_campaigns' => 5,
        'used_users' => 1,
        'used_campaigns' => 0,
        'action' => 'user_added',
    ]);

    $response = $this->getJson('/api/v1/package/registration-logs/'.$log->id, [
        'Authorization' => 'Bearer '.$this->token,
    ]);

    $response->assertOk();
    $response->assertJsonPath('data.id', $log->id);
    $response->assertJsonPath('data.action', 'user_added');
});

it('creates a registration log and updates registration used counts', function () {
    $response = $this->postJson('/api/v1/package/registration-logs', [
        'package_registration_id' => $this->registration->id,
        'action' => 'user_added',
        'delta_users' => 2,
        'delta_campaigns' => 1,
        'notes' => 'Initial usage',
    ], [
        'Authorization' => 'Bearer '.$this->token,
    ]);

    $response->assertCreated();
    $response->assertJsonPath('data.limit_users', 10);
    $response->assertJsonPath('data.limit_campaigns', 5);
    $response->assertJsonPath('data.used_users', 2);
    $response->assertJsonPath('data.used_campaigns', 1);

    $this->registration->refresh();
    expect($this->registration->used_users)->toBe(2);
    expect($this->registration->used_campaigns)->toBe(1);
});

it('returns usage summary for a registration', function () {
    $this->registration->update(['used_users' => 3, 'used_campaigns' => 2]);
    PackageRegistrationLog::factory()->count(2)->create(['package_registration_id' => $this->registration->id]);

    $response = $this->getJson('/api/v1/package/registrations/'.$this->registration->id.'/usage-summary', [
        'Authorization' => 'Bearer '.$this->token,
    ]);

    $response->assertOk();
    $response->assertJsonPath('data.limit_users', 10);
    $response->assertJsonPath('data.limit_campaigns', 5);
    $response->assertJsonPath('data.used_users', 3);
    $response->assertJsonPath('data.used_campaigns', 2);
    $response->assertJsonStructure(['data' => ['logs']]);
});

it('updates a registration log action and notes only', function () {
    $log = PackageRegistrationLog::factory()->create([
        'package_registration_id' => $this->registration->id,
        'action' => 'manual',
        'notes' => null,
    ]);

    $response = $this->putJson('/api/v1/package/registration-logs/'.$log->id, [
        'action' => 'user_added',
        'notes' => 'Updated note',
    ], [
        'Authorization' => 'Bearer '.$this->token,
    ]);

    $response->assertOk();
    $log->refresh();
    expect($log->action)->toBe('user_added');
    expect($log->notes)->toBe('Updated note');
});

it('deletes a registration log', function () {
    $log = PackageRegistrationLog::factory()->create(['package_registration_id' => $this->registration->id]);

    $response = $this->deleteJson('/api/v1/package/registration-logs/'.$log->id, [], [
        'Authorization' => 'Bearer '.$this->token,
    ]);

    $response->assertOk();
    $this->assertDatabaseMissing('package_registration_logs', ['id' => $log->id]);
});
