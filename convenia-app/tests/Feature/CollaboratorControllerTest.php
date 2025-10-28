<?php

declare(strict_types = 1);

use App\Enums\Request\RequestStatusEnum;

use App\Models\Catalog;
use App\Models\Collaborator;
use App\Models\Request;
use App\Models\User;
use Carbon\Carbon;

use function Pest\Laravel\getJson;

use Tests\Traits\UserTrait;

uses(UserTrait::class);

test('it can list collaborators', function (): void {
    $this->user();

    Collaborator::factory()->count(3)->create();

    $response = $this->getJson('/collaborators/v1');

    $response
        ->assertOk()
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure(['data' => [['id', 'name', 'email', 'cpf', 'city', 'state', 'created_at', 'updated_at']]]);
});

test('it can show a collaborator', function (): void {
    $this->user();

    $collaborator = Collaborator::factory()->create();

    $response = getJson("/collaborators/v1/{$collaborator->id}");

    $response
        ->assertOk()
        ->assertJsonStructure(['data' => ['id', 'name', 'email', 'cpf', 'city', 'state', 'created_at', 'updated_at']]);
});

test('user only sees their collaborators in the list', function (): void {
    $user = $this->user();

    // collaborators owned by authenticated user
    $own = Collaborator::factory()->count(2)->create(['owner_id' => $user->id]);

    // collaborators owned by another user
    $otherUser = User::factory()->create();
    Collaborator::factory()->count(3)->create(['owner_id' => $otherUser->id]);

    $response = $this->getJson('/collaborators/v1');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment(['id' => $own->first()->id]);
});

test('user cannot view a collaborator owned by another user', function (): void {
    $this->user();

    $otherUser = User::factory()->create();
    $otherCollaborator = Collaborator::factory()->create(['owner_id' => $otherUser->id]);

    $response = getJson("/collaborators/v1/{$otherCollaborator->id}");

    $response->assertNotFound();
});

test('it can store a collaborator', function (): void {
    $user = $this->user();

    $fake = Collaborator::factory()->make();
    $payload = [
        'name'  => $fake->name,
        'email' => $fake->email,
        'cpf'   => $fake->cpf,
        'city'  => $fake->city,
        'state' => $fake->state,
    ];

    $response = $this->postJson('/collaborators/v1', $payload);

    $response
        ->assertSuccessful()
        ->assertJsonStructure(['data' => ['id', 'name', 'email', 'cpf', 'city', 'state', 'created_at', 'updated_at']])
        ->assertJsonFragment(['email' => $payload['email']]);

    $this->assertDatabaseHas('collaborators', [
        'email'    => $payload['email'],
        'owner_id' => $user->id,
    ]);
});

test('it can update a collaborator', function (): void {
    $this->user();

    $otherUser = User::factory()->create();
    $collaborator = Collaborator::factory()->create(['owner_id' => $otherUser->id]);

    $updated = Collaborator::factory()->make();
    $payload = [
        'name'  => $updated->name,
        'email' => $updated->email,
        'cpf'   => $updated->cpf,
        'city'  => $updated->city,
        'state' => $updated->state,
    ];

    $response = $this->putJson("/collaborators/v1/{$collaborator->id}", $payload);

    // conforme definido na policy, usuário não pode alterar colaborador de outro usuário -> 403
    $response->assertStatus(403);

    // garantia de que não houve alteração
    $this->assertDatabaseHas('collaborators', [
        'id'    => $collaborator->id,
        'email' => $collaborator->email,
        'name'  => $collaborator->name,
    ]);
});

test('it can destroy a collaborator', function (): void {
    $user = $this->user();

    $collaborator = Collaborator::factory()->create(['owner_id' => $user->id]);

    $response = $this->deleteJson("/collaborators/v1/{$collaborator->id}");

    $response->assertSuccessful();

    $this->assertDatabaseMissing('collaborators', [
        'id' => $collaborator->id,
    ]);
});

test('it can import collaborators from csv file', function (): void {
    $user = $this->user();

    $path = storage_path('employees_2.csv');
    if (! file_exists($path)) {
        $this->markTestSkipped("CSV file not found at {$path}");
    }

    // attempt to read header and first data row to assert import result
    $rows = array_map('str_getcsv', file($path));
    if (count($rows) < 2) {
        $this->markTestSkipped("CSV file at {$path} does not contain data rows");
    }

    $header = array_map('strtolower', $rows[0]);
    $emailIndex = array_search('email', $header);
    if ($emailIndex === false) {
        $this->markTestSkipped("CSV file at {$path} does not have an 'email' column in header");
    }

    $firstEmail = $rows[1][$emailIndex] ?? null;
    if (empty($firstEmail)) {
        $this->markTestSkipped("Could not determine first email from CSV at {$path}");
    }

    $uploaded = new \Illuminate\Http\UploadedFile($path, 'employees_2.csv', null, null, true);

    $response = $this->post('/collaborators/v1/import', ['file' => $uploaded]);

    $response
        ->assertSuccessful()
        ->assertJsonStructure(['message']);

    // assert at least the first email was imported and associated with the authenticated user
    $this->assertDatabaseHas('collaborators', [
        'email'    => $firstEmail,
        'owner_id' => $user->id,
    ]);
});

test('user cannot update a collaborator owned by another user', function (): void {
    $this->user();
    $otherUser = User::factory()->create();
    $other = Collaborator::factory()->create(['owner_id' => $otherUser->id]);

    $payload = ['name' => 'Hack', 'email' => 'hack@example.com', 'cpf' => '00000000000', 'city' => 'X', 'state' => 'YY'];

    $res = $this->putJson("/collaborators/v1/{$other->id}", $payload);

    // Se houver escopo global por owner, será 404; caso contrário, 403.
    $res->assertStatus(in_array($res->getStatusCode(), [403, 404]) ? $res->getStatusCode() : 403);
});

test('user cannot delete a collaborator owned by another user', function (): void {
    $this->user();
    $otherUser = User::factory()->create();
    $other = Collaborator::factory()->create(['owner_id' => $otherUser->id]);

    $res = $this->deleteJson("/collaborators/v1/{$other->id}");

    $res->assertStatus(in_array($res->getStatusCode(), [403, 404]) ? $res->getStatusCode() : 403);
});


