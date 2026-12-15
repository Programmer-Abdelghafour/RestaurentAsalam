<?php

namespace Tests\Feature\Admin;

use App\Enums\ReservationStatus;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Dish;
use App\Models\NewsletterSubscriber;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MenuSeeder::class);
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_every_admin_page_renders(): void
    {
        Reservation::factory()->count(5)->create();
        ContactMessage::factory()->count(3)->create();
        NewsletterSubscriber::create(['email' => 'a@example.com']);

        foreach ([
            route('admin.dashboard'),
            route('admin.dashboard', ['mois' => 12]),
            route('admin.categories.index'),
            route('admin.categories.create'),
            route('admin.categories.edit', Category::first()),
            route('admin.dishes.index', ['statut' => 'signature']),
            route('admin.dishes.create'),
            route('admin.dishes.edit', Dish::first()),
            route('admin.reservations.index', ['statut' => 'pending']),
            route('admin.reservations.show', Reservation::first()),
            route('admin.messages.index', ['filtre' => 'non-lus']),
            route('admin.messages.show', ContactMessage::first()),
            route('admin.subscribers.index'),
            route('admin.settings.edit'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_category_crud(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Brunch', 'position' => 7, 'is_active' => 1])
            ->assertRedirect(route('admin.categories.index'));
        $category = Category::where('name', 'Brunch')->sole();
        $this->assertSame('brunch', $category->slug);

        $this->put(route('admin.categories.update', $category), ['name' => 'Brunch royal', 'is_active' => 0])->assertRedirect();
        $this->assertFalse($category->fresh()->is_active);

        $this->delete(route('admin.categories.destroy', $category))->assertRedirect();
        $this->assertModelMissing($category);
    }

    public function test_category_with_dishes_cannot_be_deleted(): void
    {
        $category = Category::has('dishes')->first();
        $this->delete(route('admin.categories.destroy', $category))->assertSessionHas('error');
        $this->assertModelExists($category);
    }

    public function test_dish_crud_with_image_upload(): void
    {
        Storage::fake('public');
        $category = Category::first();

        $this->post(route('admin.dishes.store'), [
            'category_id' => $category->id,
            'name' => 'Pastilla au pigeon',
            'description' => 'Feuilleté sucré-salé, amandes et cannelle.',
            'price' => '195,50',
            'is_available' => 1,
            'is_featured' => 1,
            'image' => UploadedFile::fake()->image('pastilla.jpg', 800, 600),
        ])->assertRedirect(route('admin.dishes.index'));

        $dish = Dish::where('name', 'Pastilla au pigeon')->sole();
        $this->assertEquals(195.5, $dish->price);
        $this->assertTrue($dish->is_featured);
        Storage::disk('public')->assertExists($dish->image);

        $oldImage = $dish->image;
        $this->put(route('admin.dishes.update', $dish), [
            'category_id' => $category->id,
            'name' => 'Pastilla royale',
            'description' => 'Nouvelle recette.',
            'price' => 210,
            'image' => UploadedFile::fake()->image('new.png'),
        ])->assertRedirect();
        $dish->refresh();
        $this->assertSame('Pastilla royale', $dish->name);
        $this->assertFalse($dish->is_available);
        Storage::disk('public')->assertMissing($oldImage);

        $this->patch(route('admin.dishes.toggle', $dish), ['field' => 'is_available'])->assertRedirect();
        $this->assertTrue($dish->fresh()->is_available);

        $this->delete(route('admin.dishes.destroy', $dish))->assertRedirect();
        $this->assertModelMissing($dish);
        Storage::disk('public')->assertMissing($dish->image);
    }

    public function test_dish_validation_rejects_bad_input(): void
    {
        $this->post(route('admin.dishes.store'), [
            'category_id' => 999,
            'price' => -5,
            'image' => UploadedFile::fake()->create('menu.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors(['category_id', 'name', 'description', 'price', 'image']);
    }

    public function test_reservation_can_be_confirmed_rejected_and_deleted(): void
    {
        $reservation = Reservation::factory()->create();

        $this->patch(route('admin.reservations.status', $reservation), ['status' => 'confirmed', 'admin_note' => 'Terrasse'])->assertRedirect();
        $reservation->refresh();
        $this->assertSame(ReservationStatus::Confirmed, $reservation->status);
        $this->assertSame('Terrasse', $reservation->admin_note);
        $this->assertNotNull($reservation->handled_at);

        $this->patch(route('admin.reservations.status', $reservation), ['status' => 'rejected'])->assertRedirect();
        $this->assertSame(ReservationStatus::Rejected, $reservation->fresh()->status);

        $this->patch(route('admin.reservations.status', $reservation), ['status' => 'bogus'])->assertSessionHasErrors('status');

        $this->delete(route('admin.reservations.destroy', $reservation))->assertRedirect(route('admin.reservations.index'));
        $this->assertModelMissing($reservation);
    }

    public function test_messages_are_marked_read_and_can_be_deleted(): void
    {
        $message = ContactMessage::factory()->create(['read_at' => null]);

        $this->get(route('admin.messages.show', $message))->assertOk()->assertSee($message->subject);
        $this->assertNotNull($message->fresh()->read_at);

        $this->patch(route('admin.messages.toggle-read', $message))->assertRedirect();
        $this->assertNull($message->fresh()->read_at);

        $this->delete(route('admin.messages.destroy', $message))->assertRedirect();
        $this->assertModelMissing($message);
    }

    public function test_settings_update_is_reflected_on_public_site(): void
    {
        $values = Setting::allSettings();
        $values['phone'] = '+212 5 00 00 00 00';
        $values['name'] = 'Le Goût Royal';

        $this->put(route('admin.settings.update'), $values)->assertRedirect(route('admin.settings.edit'));
        $this->assertSame('+212 5 00 00 00 00', Setting::allSettings()['phone']);

        $this->get(route('contact'))->assertSee('+212 5 00 00 00 00');
    }

    public function test_subscribers_can_be_exported_and_removed(): void
    {
        $subscriber = NewsletterSubscriber::create(['email' => 'vip@example.com']);

        $export = $this->get(route('admin.subscribers.export'))->assertOk();
        $this->assertStringContainsString('vip@example.com', $export->streamedContent());

        $this->delete(route('admin.subscribers.destroy', $subscriber))->assertRedirect();
        $this->assertModelMissing($subscriber);
    }
}
