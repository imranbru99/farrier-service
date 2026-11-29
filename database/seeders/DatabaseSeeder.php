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
                'phone' => '(352) 555-0178',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ironstridefarrier.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(352) 555-0178',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'routes@ironstridefarrier.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(352) 555-0178',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ironstride Farrier Co',
            'company_phone' => '(352) 555-0178',
            'company_email' => 'hello@ironstridefarrier.example',
            'whatsapp' => '13525550178',
            'service_area' => 'Ocala, Belleview, Dunnellon, Williston & Marion County',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Hoof Trim', 'sku' => 'FR-TRIM', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Front Shoes Pair', 'sku' => 'FR-SHOE-F', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Full Set Shoes', 'sku' => 'FR-SHOE-4', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 185, 'stock_qty' => 999],
            ['name' => 'Therapeutic Reset Visit', 'sku' => 'FR-THER', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'Glue-On Kit', 'sku' => 'SUP-GLUE', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 20],
            ['name' => 'Pads Pair', 'sku' => 'SUP-PAD', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 50],
            ['name' => 'Nail Box', 'sku' => 'SUP-NAIL', 'category' => 'supplies', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 35],
            ['name' => 'Emergency Callout Fee', 'sku' => 'FR-EMERG', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Cross', 'email' => 'dana@example.com', 'phone' => '(352) 555-3301', 'company' => null, 'city' => 'Ocala', 'state' => 'FL', 'zip' => '34471', 'address' => '200 SE 17th St'],
            ['name' => 'Miles Orth', 'email' => 'miles@marionsporthorses.com', 'phone' => '(352) 555-3310', 'company' => 'Marion Sport Horses', 'city' => 'Belleview', 'state' => 'FL', 'zip' => '34420', 'address' => '100 Baseline Rd'],
            ['name' => 'Greta Voss', 'email' => 'ops@rainbowbarns.com', 'phone' => '(352) 555-3399', 'company' => 'Rainbow Barns', 'city' => 'Dunnellon', 'state' => 'FL', 'zip' => '34432', 'address' => '50 W Pennsylvania'],
            ['name' => 'Sean Blake', 'email' => 'sean.blake@example.com', 'phone' => '(352) 555-3188', 'company' => null, 'city' => 'Williston', 'state' => 'FL', 'zip' => '32696', 'address' => '20 NW Main'],
            ['name' => 'Nina Park', 'email' => 'nina@oakandpine.org', 'phone' => '(352) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Ocala', 'state' => 'FL', 'zip' => '34474', 'address' => '300 SW College Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Full set — Cross hunter', 'service_type' => 'shoe', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 185],
            ['customer' => 1, 'title' => 'Barn day — Marion Sport', 'service_type' => 'barn_day', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 980],
            ['customer' => 2, 'title' => 'Trim cycle — Rainbow Barns', 'service_type' => 'trim', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 330],
            ['customer' => 3, 'title' => 'Therapeutic reset — Blake', 'service_type' => 'therapy', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 160, 'final_amount' => 160],
            ['customer' => 4, 'title' => 'Lost shoe emergency — Park', 'service_type' => 'emergency', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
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
                    'notes' => 'Seeded demo job for Ironstride ERP.',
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
            ['title' => 'Shoeing — Cross barn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'shoe',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Barn day — Marion Sport Horses'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'barn_day',
                'starts_at' => now()->addDays(2)->setTime(9, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Cycle Dates Beat Panic Texts',
                'excerpt' => 'Overgrown hooves and lost shoes are scheduling problems.',
                'cover' => 'https://images.unsplash.com/photo-1566251037378-85b29b629f63?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ironstride tracks intervals per horse so the next visit is planned before the crisis.",
            ],
            [
                'title' => 'Barn-Day Routing in Marion County',
                'excerpt' => 'Clustered stalls save hours of truck time.',
                'cover' => 'https://images.unsplash.com/photo-1598974357801-cbca100e65d3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We sequence horses by barn map so equipment moves less and horses wait less.",
            ],
            [
                'title' => 'Therapeutic Notes Owners Can Re-Read',
                'excerpt' => 'Angles and follow-ups belong on the record.',
                'cover' => 'https://images.unsplash.com/photo-1553284965-83fd3e82fa5a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Reset jobs store photo notes and next-check windows for owners and vets.",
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
            ['category' => 'issues', 'title' => 'Lost shoe before a show', 'body' => "1. Call for emergency reset availability.
2. Restrict work until reset.
3. Confirm pad/shoe notes on file.
4. Reschedule regular cycle if needed."],
            ['category' => 'issues', 'title' => 'Horse sore after trim', 'body' => "Rest as advised, check for abscess signs with your vet, and note findings on the horse record before the next visit."],
            ['category' => 'guides', 'title' => 'Barn prep for farrier day', 'body' => "1. Horses in stalls or catch pens.
2. Clean dry work area.
3. Share prior shoe notes.
4. Have gate codes ready."],
            ['category' => 'guides', 'title' => 'From first trim to steady cycle', 'body' => "Intake.
Baseline trim/shoe.
Set interval.
Route schedule.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add barns/owners.
2. Create cycle jobs.
3. Schedule routes.
4. Track shoes and pads.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cycles, inventory, invoices, routing.
Staff: field-facing appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Shoe size missing on truck', 'body' => "Check horse shoe notes before route. Adjust inventory after purchase. Link sizes to performance shoe jobs."],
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
