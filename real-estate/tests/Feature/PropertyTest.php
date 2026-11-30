<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_property_with_valid_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $image = UploadedFile::fake()->image('matara-house.jpg', 800, 600);

        $response = $this->actingAs($user)->post(route('properties.store'), [
            'title' => '3-Bedroom House in Matara',
            'property_image' => $image,
            'description' => 'Spacious family house located near Matara town with garden and parking.',
            'location' => 'Nupe, Matara',
            'price' => 22500000,
            'contact_number' => '077-1234567',
        ]);

        $response->assertRedirect(route('properties.my-listings'));
        $response->assertSessionHas('success');

        $property = Property::first();
        $this->assertNotNull($property);
        $this->assertEquals($user->id, $property->user_id);
        $this->assertEquals('3-Bedroom House in Matara', $property->title);
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_property_creation_rejects_invalid_image_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $invalidFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)->post(route('properties.store'), [
            'title' => 'Test Property',
            'property_image' => $invalidFile,
            'description' => 'This description is long enough to pass validation.',
            'location' => 'Galle',
            'price' => 15000000,
            'contact_number' => '071-1234567',
        ]);

        $response->assertSessionHasErrors('property_image');
        $this->assertDatabaseCount('properties', 0);
    }

    public function test_authenticated_user_can_view_all_properties(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Property::factory()->create(['user_id' => $userA->id, 'title' => 'House in Matara']);
        Property::factory()->create(['user_id' => $userB->id, 'title' => 'Apartment in Colombo']);

        $response = $this->actingAs($userA)->get(route('properties.index'));

        $response->assertStatus(200);
        $response->assertSee('House in Matara');
        $response->assertSee('Apartment in Colombo');
    }

    public function test_authenticated_user_can_view_property_details_and_404_for_missing(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create([
            'user_id' => $user->id,
            'title' => 'Beach Villa in Weligama',
        ]);

        $this->actingAs($user)
            ->get(route('properties.show', $property))
            ->assertStatus(200)
            ->assertSee('Beach Villa in Weligama');

        $this->actingAs($user)
            ->get('/properties/99999')
            ->assertStatus(404);
    }

    public function test_my_listings_displays_only_logged_in_users_properties(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Property::factory()->create(['user_id' => $userA->id, 'title' => 'My Own House']);
        Property::factory()->create(['user_id' => $userB->id, 'title' => 'Other User House']);

        $response = $this->actingAs($userA)->get(route('properties.my-listings'));

        $response->assertStatus(200);
        $response->assertSee('My Own House');
        $response->assertDontSee('Other User House');
    }

    public function test_owner_can_update_property_and_preserve_existing_image(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->create([
            'user_id' => $user->id,
            'title' => 'Old Title',
            'property_image' => 'images/samples/house-1.svg',
        ]);

        $response = $this->actingAs($user)->put(route('properties.update', $property), [
            'title' => 'Updated House Title',
            'description' => 'Updated detailed description for the house in Matara.',
            'location' => 'Matara Town',
            'price' => 26000000,
            'contact_number' => '077-9998888',
        ]);

        $response->assertRedirect(route('properties.my-listings'));
        $property->refresh();

        $this->assertEquals('Updated House Title', $property->title);
        $this->assertEquals('images/samples/house-1.svg', $property->property_image);
    }

    public function test_owner_can_delete_property_and_its_uploaded_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $path = UploadedFile::fake()->image('delete-me.jpg')->store('properties', 'public');

        $property = Property::factory()->create([
            'user_id' => $user->id,
            'property_image' => $path,
        ]);

        $response = $this->actingAs($user)->delete(route('properties.destroy', $property));

        $response->assertRedirect(route('properties.my-listings'));
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
