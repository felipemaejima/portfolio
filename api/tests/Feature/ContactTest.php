<?php

use App\Models\User;
use App\Modules\Contact\Jobs\ForwardContactMessage;
use App\Modules\Contact\Models\ContactLink;
use App\Modules\Contact\Models\ContactMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Queue;

function contactAdminToken(): string
{
    return User::factory()->admin()->create()->createToken('auth')->plainTextToken;
}

it('lists contact links publicly', function () {
    ContactLink::factory()->count(2)->create();

    $this->getJson('/api/v1/contact-links')->assertOk()->assertJsonCount(2, 'data');
});

it('requires admin to write contact links', function () {
    $this->postJson('/api/v1/contact-links', [])->assertUnauthorized();

    $token = User::factory()->create()->createToken('auth')->plainTextToken;
    $this->withToken($token)->postJson('/api/v1/contact-links', ['label' => 'Email', 'value' => 'a@b.com'])
        ->assertForbidden();
});

it('lets the admin CRUD a contact link', function () {
    $token = contactAdminToken();

    $id = $this->withToken($token)->postJson('/api/v1/contact-links', [
        'label' => 'GitHub', 'value' => 'https://github.com/me',
    ])->assertCreated()->json('data.id');

    $this->withToken($token)->putJson("/api/v1/contact-links/{$id}", ['value' => 'https://github.com/other'])
        ->assertOk()
        ->assertJsonPath('data.value', 'https://github.com/other');

    $this->withToken($token)->deleteJson("/api/v1/contact-links/{$id}")->assertNoContent();

    expect(ContactLink::find($id))->toBeNull();
});

it('accepts a public contact message and enqueues it for dispatch', function () {
    Queue::fake();

    $this->postJson('/api/v1/contact-messages', [
        'name' => 'Fulano',
        'email' => 'fulano@example.com',
        'message' => 'Gostaria de conversar sobre um projeto.',
    ])->assertCreated()->assertJsonPath('data.name', 'Fulano');

    expect(ContactMessage::count())->toBe(1);
    Queue::assertPushed(ForwardContactMessage::class);
});

it('validates the contact message', function () {
    $this->postJson('/api/v1/contact-messages', ['email' => 'not-an-email'])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['name', 'email', 'message']);
});

it('only lets the admin read received messages', function () {
    ContactMessage::factory()->count(3)->create();

    $this->getJson('/api/v1/contact-messages')->assertUnauthorized();

    // forgetGuards() resets the guard's cached user between differently
    // authenticated requests (in production each request is already isolated).
    Auth::forgetGuards();
    $userToken = User::factory()->create()->createToken('auth')->plainTextToken;
    $this->withToken($userToken)->getJson('/api/v1/contact-messages')->assertForbidden();

    Auth::forgetGuards();
    $adminToken = contactAdminToken();
    $this->withToken($adminToken)->getJson('/api/v1/contact-messages')
        ->assertOk()
        ->assertJsonCount(3, 'data');
});
