<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Partner;
use Illuminate\Database\Seeder;

/**
 * Initial site content (previously hard-coded in config/terra.php).
 * Only seeds a table when it is empty, so it is safe to re-run.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Partner::doesntExist()) {
            // PLACEHOLDERS — replace with real partners from the admin dashboard.
            foreach (range(1, 6) as $i) {
                Partner::create([
                    'name' => sprintf('Partner %02d', $i),
                    'logo' => "images/partners/partner-{$i}.svg",
                    'sort_order' => $i,
                ]);
            }
        }

        if (Faq::doesntExist()) {
            $faqs = [
                ['general', true, 'How do I list my property on Terra?', 'Create an account, add your property details and photos, and our team reviews the listing before it appears on the marketplace.'],
                ['general', true, 'Which areas does Terra cover?', 'All 30 districts of Rwanda, with the widest selection in Kigali.'],
                ['general', false, 'Can I buy architectural designs on Terra?', 'Yes. Our marketplace includes architectural designs alongside houses, apartments and land.'],
                ['buying', true, 'Do I need an agent to buy or rent?', 'No. You can contact sellers directly. If you would like guidance, Terra Brokerage pairs you with an experienced agent.'],
                ['buying', false, 'How are agents and listings verified?', 'Our team reviews every listing before it goes live and screens agents, including identity checks. Land listings are checked against their UPI.'],
                ['buying', false, 'Is the first consultation free?', 'Yes. Your first consultation with a Terra consultant is free.'],
                ['rentals', true, 'Can I manage several buildings and tenants?', 'Yes. Smart Rental Management covers buildings, units, tenants, leases, rent collection, payments and maintenance in one dashboard.'],
                ['rentals', false, 'Where do I log in to rental management?', 'Rental management runs at rent.terra.rw. Use the "Manage Rentals" link in the menu to open it.'],
                ['support', false, 'How quickly will you reply?', 'On WhatsApp we typically reply within minutes during working hours. Emails and contact-form messages are answered within 24 hours.'],
                ['support', false, 'What are your working hours?', 'Monday to Friday 9:00 AM – 6:00 PM and Saturday 10:00 AM – 2:00 PM. We are closed on Sundays.'],
            ];

            foreach ($faqs as $i => [$category, $home, $question, $answer]) {
                Faq::create([
                    'category' => $category,
                    'show_on_home' => $home,
                    'question' => $question,
                    'answer' => $answer,
                    'sort_order' => $i + 1,
                ]);
            }
        }
    }
}
