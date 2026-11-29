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
                'phone' => '(305) 555-0615',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@festoonlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(305) 555-0615',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@festoonlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(305) 555-0615',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Festoon Lane Party',
            'company_phone' => '(305) 555-0615',
            'company_email' => 'hello@festoonlane.example',
            'whatsapp' => '13055550615',
            'service_area' => 'Miami, Coral Gables, Little Havana, Brickell & Miami Beach',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Balloon Garland Install', 'sku' => 'PS-GAR', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Tableware Set (20 guests)', 'sku' => 'PS-TBL', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 80],
            ['name' => 'Backdrop Stand Rental Day', 'sku' => 'EQ-BCK', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 75, 'stock_qty' => 12],
            ['name' => 'Linen Pack (10)', 'sku' => 'EQ-LIN', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 20],
            ['name' => 'Helium Fill (per balloon)', 'sku' => 'SVC-HE', 'category' => 'service', 'unit_cost' => 0.4, 'unit_price' => 1.25, 'stock_qty' => 999],
            ['name' => 'Custom Pull List Build', 'sku' => 'PS-PULL', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Confetti / Favor Bundle', 'sku' => 'SUP-FAV', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 100],
            ['name' => 'Pickup Window Reservation', 'sku' => 'PS-PKU', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 15, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lucia Ramirez', 'email' => 'lucia@example.com', 'phone' => '(305) 555-7501', 'company' => null, 'city' => 'Miami', 'state' => 'FL', 'zip' => '33135', 'address' => '1400 SW 8th St'],
            ['name' => 'Andre Cole', 'email' => 'andre@brickellbash.example', 'phone' => '(305) 555-7510', 'company' => 'Brickell Bash Co', 'city' => 'Miami', 'state' => 'FL', 'zip' => '33131', 'address' => '200 S Biscayne Blvd'],
            ['name' => 'Sofia Delgado', 'email' => 'ops@gablesevents.org', 'phone' => '(305) 555-7599', 'company' => 'Gables Events', 'city' => 'Coral Gables', 'state' => 'FL', 'zip' => '33134', 'address' => '100 Miracle Mile'],
            ['name' => 'Marcus Lee', 'email' => 'marcus.lee@example.com', 'phone' => '(305) 555-7588', 'company' => null, 'city' => 'Miami Beach', 'state' => 'FL', 'zip' => '33139', 'address' => '400 Ocean Dr'],
            ['name' => 'Elena Vargas', 'email' => 'elena@littlehavanaplans.example', 'phone' => '(305) 555-7577', 'company' => 'Little Havana Plans', 'city' => 'Miami', 'state' => 'FL', 'zip' => '33130', 'address' => '900 SW 1st St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Quince balloon arch — Ramirez', 'service_type' => 'balloon', 'status' => 'scheduled', 'sq_ft' => 80, 'quoted_amount' => 285],
            ['customer' => 1, 'title' => 'Corporate mixer — Brickell Bash', 'service_type' => 'tableware', 'status' => 'in_progress', 'sq_ft' => 120, 'quoted_amount' => 390],
            ['customer' => 2, 'title' => 'Backdrop rental — Gables Events', 'service_type' => 'decor', 'status' => 'quoted', 'sq_ft' => 60, 'quoted_amount' => 245],
            ['customer' => 3, 'title' => 'Helium fills — Lee birthday', 'service_type' => 'helium', 'status' => 'completed', 'sq_ft' => 40, 'quoted_amount' => 50, 'final_amount' => 50],
            ['customer' => 4, 'title' => 'Pull list + pickup — Little Havana Plans', 'service_type' => 'pulllist', 'status' => 'invoiced', 'sq_ft' => 100, 'quoted_amount' => 185, 'final_amount' => 185],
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
                    'notes' => 'Seeded demo job for Festoon ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Color board consult — Lucia Ramirez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Event pickup — Brickell Bash'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(10, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Pull Lists Beat Impulse Aisles',
                'excerpt' => 'Counts before color chaos.',
                'cover' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Festoon builds Miami event carts from guest counts so you leave with what the table needs.",
            ],
            [
                'title' => 'Helium Inventory Is a Saturday Metric',
                'excerpt' => 'Empty tanks ruin timelines.',
                'cover' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1200&q=80',
                'body' => "Fill tickets track levels before peak so DIY balloon runs still work.",
            ],
            [
                'title' => 'Décor Rentals Need Photo Returns',
                'excerpt' => 'Damage notes keep deposits fair.',
                'cover' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200&q=80',
                'body' => "Backdrops and linens check in against the same photos that left the shop.",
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
            ['category' => 'issues', 'title' => 'Balloon colors do not match board', 'body' => "1. Recheck approved palette.
2. Swap stock SKUs.
3. Photo the new set.
4. Update the order notes."],
            ['category' => 'issues', 'title' => 'Helium tank empty mid-fill', 'body' => "Switch tanks, log level, and restage inventory before next pickup."],
            ['category' => 'guides', 'title' => 'Prep your party pull list', 'body' => "1. Guest count.
2. Color board.
3. Balloon vs tableware split.
4. Pickup window.
5. Rental return date."],
            ['category' => 'guides', 'title' => 'From consult to event morning', 'body' => "Consult.
Pull list.
Deposit.
Stage.
Pickup.
Return rentals.
Final invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create event orders.
3. Schedule pickups.
4. Track helium and rentals.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: pull lists and helium fills."],
            ['category' => 'troubleshoot', 'title' => 'Rental linen count short on return', 'body' => "Compare checkout photos, charge missing SKUs, and quarantine incomplete packs."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
