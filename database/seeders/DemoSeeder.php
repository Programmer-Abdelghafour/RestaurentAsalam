<?php

namespace Database\Seeders;

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Reservation::factory()->count(90)->create();
        Reservation::factory()->count(8)->upcoming()->create();
        ContactMessage::factory()->count(12)->create();
        ContactMessage::factory()->count(4)->unread()->create();

        foreach (['amina.benali@gmail.com', 'julien.moreau@outlook.fr', 'sara.elidrissi@gmail.com'] as $email) {
            NewsletterSubscriber::firstOrCreate(['email' => $email]);
        }
    }
}
