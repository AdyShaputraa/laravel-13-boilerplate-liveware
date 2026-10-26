<?php

use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('guests cannot access items index', function () {
    $this->get(route('items.index'))->assertRedirect(route('login'));
});

test('guests cannot access items create', function () {
    $this->get(route('items.create'))->assertRedirect(route('login'));
});

test('authenticated verified user can view items index', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($user)
        ->get(route('items.index'))
        ->assertOk()
        ->assertSee(__('Items'));
});

test('user can create an item', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($user);

    Livewire::test('pages::items.create')
        ->set('code', 'ITM-0001')
        ->set('name', 'Test Item')
        ->set('description', 'Description')
        ->set('is_active', true)
        ->call('save')
        ->assertRedirect(route('items.index'));

    $this->assertDatabaseHas('items', [
        'code' => 'ITM-0001',
        'name' => 'Test Item',
        'is_active' => true,
    ]);
});

test('create item requires code and name', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($user);

    Livewire::test('pages::items.create')
        ->set('code', '')
        ->set('name', '')
        ->call('save')
        ->assertHasErrors(['code', 'name']);
});

test('code must be unique on create', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    Item::factory()->create(['code' => 'ITM-0001']);

    $this->actingAs($user);

    Livewire::test('pages::items.create')
        ->set('code', 'ITM-0001')
        ->set('name', 'Another Item')
        ->call('save')
        ->assertHasErrors(['code']);
});

test('user can update an item', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $item = Item::factory()->create(['code' => 'ITM-0001', 'name' => 'Old Name']);

    $this->actingAs($user);

    Livewire::test('pages::items.edit', ['item' => $item])
        ->set('name', 'New Name')
        ->call('save')
        ->assertRedirect(route('items.index'));

    $this->assertDatabaseHas('items', [
        'id' => $item->id,
        'name' => 'New Name',
    ]);
});

test('code must be unique on update except current item', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $itemA = Item::factory()->create(['code' => 'ITM-0001']);
    $itemB = Item::factory()->create(['code' => 'ITM-0002']);

    $this->actingAs($user);

    Livewire::test('pages::items.edit', ['item' => $itemB])
        ->set('code', 'ITM-0001')
        ->call('save')
        ->assertHasErrors(['code']);

    // Same code should be allowed
    Livewire::test('pages::items.edit', ['item' => $itemA])
        ->set('code', 'ITM-0001')
        ->set('name', 'Updated')
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect(route('items.index'));
});

test('user can delete an item', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $item = Item::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::items.index')
        ->call('deleteItem', $item->id);

    $this->assertDatabaseMissing('items', ['id' => $item->id]);
});

test('user can search items', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    Item::factory()->create(['code' => 'ITM-ABC', 'name' => 'Alpha']);
    Item::factory()->create(['code' => 'ITM-XYZ', 'name' => 'Beta']);

    $this->actingAs($user);

    Livewire::test('pages::items.index')
        ->set('search', 'ABC')
        ->assertSee('Alpha')
        ->assertDontSee('Beta');
});

test('user can filter items by status', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    Item::factory()->create(['name' => 'ActiveItem', 'is_active' => true]);
    Item::factory()->create(['name' => 'InactiveItem', 'is_active' => false]);

    $this->actingAs($user);

    Livewire::test('pages::items.index')
        ->set('status', 'active')
        ->assertSee('ActiveItem')
        ->assertDontSee('InactiveItem');

    Livewire::test('pages::items.index')
        ->set('status', 'inactive')
        ->assertSee('InactiveItem')
        ->assertDontSee('ActiveItem');
});

test('items index has pagination', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    Item::factory()->count(15)->create();

    $this->actingAs($user)
        ->get(route('items.index'))
        ->assertOk();
});

test('user can view item detail', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $item = Item::factory()->create();

    $this->actingAs($user)
        ->get(route('items.show', $item))
        ->assertOk()
        ->assertSee($item->name);
});

test('showing non-existent item returns 404', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($user)
        ->get(route('items.show', 999999))
        ->assertNotFound();
});
