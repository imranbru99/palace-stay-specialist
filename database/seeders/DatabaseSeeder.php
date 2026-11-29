<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(401) 555-4822',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@courtspan.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(401) 555-4822',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'stays@courtspan.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(401) 555-4822',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Courtspan Palace Match',
            'company_phone' => '(401) 555-4822',
            'company_email' => 'hello@courtspan.example',
            'whatsapp' => '14015554822',
            'service_area' => 'Newport, Rhode Island & U.S. palace stay specialist corridors',
            'tax_rate' => '7.0',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Intake Brief', 'sku' => 'CS-BRIEF', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 620, 'stock_qty' => 999],
            ['name' => 'Court Match Desk', 'sku' => 'CS-COURT', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 1180, 'stock_qty' => 999],
            ['name' => 'Palace Itinerary', 'sku' => 'CS-PAL', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 480, 'stock_qty' => 999],
            ['name' => 'Wing Lodging Desk', 'sku' => 'CS-WING', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 400, 'stock_qty' => 999],
            ['name' => 'Butler Packet Routing', 'sku' => 'CS-BUTL', 'category' => 'service', 'unit_cost' => 22, 'unit_price' => 230, 'stock_qty' => 999],
            ['name' => 'Traveler Care Pack', 'sku' => 'CS-CARE', 'category' => 'supplies', 'unit_cost' => 36, 'unit_price' => 0, 'stock_qty' => 44],
            ['name' => 'Private Concierge Add-On', 'sku' => 'CS-PRIV', 'category' => 'service', 'unit_cost' => 7, 'unit_price' => 560, 'stock_qty' => 999],
            ['name' => 'Stay-Week Support Day', 'sku' => 'CS-SUP', 'category' => 'service', 'unit_cost' => 9, 'unit_price' => 250, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nora Hale', 'email' => 'nora@example.com', 'phone' => '(401) 555-4922', 'company' => null, 'city' => 'Newport', 'state' => 'RI', 'zip' => '02840', 'address' => '28 Bellevue Ave'],
            ['name' => 'Evan Brooks', 'email' => 'evan@bellevuecollective.example', 'phone' => '(401) 555-4931', 'company' => 'Bellevue Collective', 'city' => 'Newport', 'state' => 'RI', 'zip' => '02840', 'address' => '100 Bellevue Ave'],
            ['name' => 'Maya Quinn', 'email' => 'ops@middletownserve.example', 'phone' => '(401) 555-4992', 'company' => 'Middletown Serve Collective', 'city' => 'Middletown', 'state' => 'RI', 'zip' => '02842', 'address' => '200 Aquidneck Ave'],
            ['name' => 'Theo Park', 'email' => 'theo.park@example.com', 'phone' => '(401) 555-4882', 'company' => null, 'city' => 'Jamestown', 'state' => 'RI', 'zip' => '02835', 'address' => '222 Narragansett Ave'],
            ['name' => 'Avery Ng', 'email' => 'avery@courtspannet.example', 'phone' => '(401) 555-4872', 'company' => 'Courtspan Network', 'city' => 'Newport', 'state' => 'RI', 'zip' => '02840', 'address' => '300 Thames St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Brief - Hale', 'service_type' => 'brief', 'status' => 'scheduled', 'sq_ft' => 5, 'quoted_amount' => 620],
            ['customer' => 1, 'title' => 'Court - Bellevue Collective', 'service_type' => 'court', 'status' => 'in_progress', 'sq_ft' => 7, 'quoted_amount' => 1180],
            ['customer' => 2, 'title' => 'Palace - Middletown Serve', 'service_type' => 'palace', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Wing - Park', 'service_type' => 'wing', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 400, 'final_amount' => 400],
            ['customer' => 4, 'title' => 'Butler - Courtspan Net', 'service_type' => 'butler', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 230, 'final_amount' => 230],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Courtspan ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.0/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.0/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.0/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Brief - Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'brief',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Court - Bellevue Collective'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'court',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Intake Briefs Need Court Windows on Day One',
                'excerpt' => 'A vague court list creates remakes.',
                'cover' => 'https://images.unsplash.com/photo-1565929753437-b5ef4a5d8d4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Courtspan keeps wing holds and kit counts on one Newport board.",
            ],
            [
                'title' => 'Palace Itineraries Fail Without Schedule Backups',
                'excerpt' => 'A pin alone is not a palace stay plan.',
                'cover' => 'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=1200&q=80',
                'body' => "Palace jobs attach salon notes before deposits lock.",
            ],
            [
                'title' => 'Butler Packets Need Inventory Credits',
                'excerpt' => 'Group chats lose kit counts.',
                'cover' => 'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Butler jobs publish credits per stay.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Court cancelled after stay nights locked', 'body' => "Open the court desk, hold stay nights, then update the match with alternate courts."],
            ['category' => 'issues', 'title' => 'Butler packet short mid-stay', 'body' => "Pull the butler board, reissue packet notes, then confirm with the wing desk."],
            ['category' => 'guides', 'title' => 'First palace stay intake checklist', 'body' => "1. List palaces and court needs.
2. Note wing preferences.
3. Share butler windows.
4. Flag packet budget band."],
            ['category' => 'guides', 'title' => 'From intake to last checkout close', 'body' => "Intake.
Court match.
Palace itinerary.
Wing lodging.
Butler packet.
Stay-week support.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create palace stay matches.
3. Schedule intakes.
4. Track care packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stays, inventory, invoices, scheduling.
Staff: booking status and guest updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory shows zero mid-stay', 'body' => "Reconcile issued packs against open stays, restock, and pause add-ons until counts match."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
