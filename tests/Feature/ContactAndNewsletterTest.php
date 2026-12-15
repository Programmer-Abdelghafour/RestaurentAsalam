<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactAndNewsletterTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_stored(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Julien Moreau',
            'email' => 'julien@example.com',
            'subject' => 'Privatisation',
            'message' => 'Bonjour, nous souhaitons privatiser la terrasse.',
        ])->assertRedirect(route('contact'))->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', ['email' => 'julien@example.com', 'read_at' => null]);
    }

    public function test_contact_form_is_validated(): void
    {
        $this->post(route('contact.store'), ['email' => 'bad'])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
    }

    public function test_newsletter_subscription_and_duplicates(): void
    {
        $this->from(route('home'))->post(route('newsletter.store'), ['email' => 'Guest@Example.com'])
            ->assertSessionHas('newsletter_success');
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'guest@example.com']);

        $this->from(route('home'))->post(route('newsletter.store'), ['email' => 'guest@example.com'])
            ->assertSessionHasErrorsIn('newsletter', 'email');
    }
}
