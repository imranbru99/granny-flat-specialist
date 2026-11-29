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
                'phone' => '(503) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kinstead.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@kinstead.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kinstead Granny Flats',
            'company_phone' => '(503) 555-0191',
            'company_email' => 'hello@kinstead.example',
            'whatsapp' => '15035550191',
            'service_area' => 'Portland, Beaverton, Gresham & Multnomah County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Access Design Consult', 'sku' => 'ACC-DS-1', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1800, 'stock_qty' => 999],
            ['name' => 'Curbless Shower Kit', 'sku' => 'BTH-CB-1', 'category' => 'supplies', 'unit_cost' => 980, 'unit_price' => 0, 'stock_qty' => 14],
            ['name' => 'Grab-Ready Blocking Pack', 'sku' => 'BTH-GB-1', 'category' => 'supplies', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Quiet Mini-Split Bundle', 'sku' => 'HVAC-Q-1', 'category' => 'equipment', 'unit_cost' => 2100, 'unit_price' => 4800, 'stock_qty' => 10],
            ['name' => 'Zero-Step Entry Ramp Kit', 'sku' => 'ACC-RP-1', 'category' => 'supplies', 'unit_cost' => 740, 'unit_price' => 0, 'stock_qty' => 12],
            ['name' => 'Sound Batt Insulation (flat)', 'sku' => 'SND-BT-1', 'category' => 'supplies', 'unit_cost' => 420, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Permit Coordination', 'sku' => 'PER-GF-1', 'category' => 'service', 'unit_cost' => 800, 'unit_price' => 2400, 'stock_qty' => 999],
            ['name' => 'Caregiver Doc Pack', 'sku' => 'DOC-CG-1', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 0, 'stock_qty' => 100],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Park', 'email' => 'helen@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1800 SE Hawthorne'],
            ['name' => 'David Ruiz', 'email' => 'david@willamettehomes.com', 'phone' => '(503) 555-3310', 'company' => 'Willamette Homes', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4755 SW Griffith Dr'],
            ['name' => 'Amira Cole', 'email' => 'ops@riverflats.com', 'phone' => '(503) 555-3399', 'company' => 'River Flats Care', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '3200 SE Division'],
            ['name' => 'Tom Nguyen', 'email' => 'tom.nguyen@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '500 NE Division'],
            ['name' => 'Sofia Berg', 'email' => 'sofia@oakandpine.org', 'phone' => '(503) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97213', 'address' => '4100 NE Sandy'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Zero-step granny flat — Hawthorne', 'service_type' => 'build', 'status' => 'scheduled', 'sq_ft' => 520, 'quoted_amount' => 198000],
            ['customer' => 1, 'title' => 'Accessible bath + HVAC — Beaverton', 'service_type' => 'bath', 'status' => 'in_progress', 'sq_ft' => 80, 'quoted_amount' => 28500],
            ['customer' => 2, 'title' => 'Access planning — River Flats family', 'service_type' => 'access', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 1800],
            ['customer' => 3, 'title' => 'Permit + shell — Gresham alley flat', 'service_type' => 'permit', 'status' => 'completed', 'sq_ft' => 480, 'quoted_amount' => 142000, 'final_amount' => 139500],
            ['customer' => 4, 'title' => 'Caregiver handoff — Sandy Blvd', 'service_type' => 'handoff', 'status' => 'invoiced', 'sq_ft' => 500, 'quoted_amount' => 210000, 'final_amount' => 208000],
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
                    'notes' => 'Seeded demo job for Kinstead ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Family consult — Park flat'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Bath rough-in — Ruiz'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'site',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Makes a True Granny Flat (Not Just a Tiny ADU)',
                'excerpt' => 'Aging-in-place details beat square footage every time.',
                'cover' => 'https://images.unsplash.com/photo-1600573472550-8090b5e0745e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kinstead prioritizes entries, bathrooms, and quiet HVAC so parents can live independently without fighting the main house.",
            ],
            [
                'title' => 'Talking With Siblings About a Backyard Flat',
                'excerpt' => 'Shared budgets and caregiving roles need a single plan.',
                'cover' => 'https://images.unsplash.com/photo-1600566752229-450f59d4c2b2?auto=format&fit=crop&w=1200&q=80',
                'body' => "We run family consults that capture who pays, who visits, and what mobility needs matter before drawings start.",
            ],
            [
                'title' => 'Portland Weather and Granny Flat Shells',
                'excerpt' => 'Rain screens and drainage keep caregiver units healthy.',
                'cover' => 'https://images.unsplash.com/photo-1600210491892-03d54c0aaf43?auto=format&fit=crop&w=1200&q=80',
                'body' => "PNW moisture is unforgiving. Kinstead details weather barriers and site drainage so flats stay dry year-round.",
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
            ['category' => 'issues', 'title' => 'Parent cannot clear the threshold', 'body' => "Install zero-step path or short ramp. Confirm door widths and swing. Kinstead can retrofit entries on existing flats."],
            ['category' => 'issues', 'title' => 'Noise between main house and flat', 'body' => "Add insulation, seal penetrations, and review HVAC placement. Quiet systems are part of our standard packages."],
            ['category' => 'guides', 'title' => 'Family checklist before the consult', 'body' => "List mobility needs. Note caregiver schedules. Gather survey if available. Align siblings on budget range."],
            ['category' => 'guides', 'title' => 'From consult to move-in', 'body' => "Week 0: Family consult.
Weeks 1–5: Design + permit.
Build phase: Accessible shell and baths.
Handoff: Systems packet for caregivers."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add family customers.
2. Create a granny flat job.
3. Schedule consults and inspections.
4. Track access packages.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field records and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Bath kit stock zero but warehouse has crates', 'body' => "Adjust stock_qty after count. Check open jobs holding allocations."],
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
