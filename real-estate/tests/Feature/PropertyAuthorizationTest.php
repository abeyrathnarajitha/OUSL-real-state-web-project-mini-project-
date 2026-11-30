<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_a_cannot_edit_user_bs_property(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $propertyB = Property::factory()->create(['user_id' => $userB->id]);

        $this->actingAs($userA)
            ->get(route('properties.edit', $propertyB))
            ->assertStatus(403);

        $this->actingAs($userA)
            ->put(route('properties.update', $propertyB), [
                'title' => 'Hacked Title',
                'description' => 'Trying to update another user property.',
                'location' => 'Colombo',
                'price' => 1000,
                'contact_number' => '077-0000000',
            ])
            ->assertStatus(403);
    }

    public function test_user_a_cannot_delete_user_bs_property(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $propertyB = Property::factory()->create(['user_id' => $userB->id]);

        $this->actingAs($userA)
            ->delete(route('properties.destroy', $propertyB))
            ->assertStatus(403);

        $this->assertDatabaseHas('properties', ['id' => $propertyB->id]);
    }

    public function test_user_a_cannot_spoof_user_id_when_creating_or_updating_property(): void
    {
        Storage::fake('public');
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // Attempt to create a property with user_id set to User B
        $this->actingAs($userA)->post(route('properties.store'), [
            'user_id' => $userB->id,
            'title' => 'Spoof Test Property',
            'property_image' => UploadedFile::fake()->image('house.jpg'),
            'description' => 'Testing that user_id from request is ignored.',
            'location' => 'Matara',
            'price' => 18000000,
            'contact_number' => '077-1112222',
        ]);

        $property = Property::where('title', 'Spoof Test Property')->first();
        $this->assertNotNull($property);
        $this->assertEquals($userA->id, $property->user_id);

        // Attempt to change user_id during update
        $this->actingAs($userA)->put(route('properties.update', $property), [
            'user_id' => $userB->id,
            'title' => 'Spoof Test Property Updated',
            'description' => 'Testing that user_id cannot be changed on update.',
            'location' => 'Matara',
            'price' => 19000000,
            'contact_number' => '077-1112222',
        ]);

        $property->refresh();
        $this->assertEquals($userA->id, $property->user_id);
    }

    public function test_guests_cannot_create_or_manage_properties(): void
    {
        $property = Property::factory()->create();

        $this->get(route('properties.create'))->assertRedirect(route('login'));
        $this->post(route('properties.store'), [])->assertRedirect(route('login'));
        $this->get(route('properties.edit', $property))->assertRedirect(route('login'));
        $this->put(route('properties.update', $property), [])->assertRedirect(route('login'));
        $this->delete(route('properties.destroy', $property))->assertRedirect(route('login'));
    }
}
