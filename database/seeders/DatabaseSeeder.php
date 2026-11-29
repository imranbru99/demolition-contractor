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
                'phone' => '(602) 555-0144',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@breaklinedemo.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(602) 555-0144',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@breaklinedemo.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(602) 555-0144',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Breakline Demolition',
            'company_phone' => '(602) 555-0144',
            'company_email' => 'hello@breaklinedemo.example',
            'whatsapp' => '16025550144',
            'service_area' => 'Phoenix, Tempe, Mesa, Scottsdale & Valley metros',
            'tax_rate' => '8.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => '40yd Roll-Off Day', 'sku' => 'DEMO-RO-40', 'category' => 'haul', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 12],
            ['name' => '20yd Roll-Off Day', 'sku' => 'DEMO-RO-20', 'category' => 'haul', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 18],
            ['name' => 'Concrete Saw Blade', 'sku' => 'DEMO-BLADE-1', 'category' => 'tools', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 24],
            ['name' => 'Poly Containment Roll', 'sku' => 'DEMO-POLY-100', 'category' => 'dust', 'unit_cost' => 28, 'unit_price' => 65, 'stock_qty' => 40],
            ['name' => 'Breaker Bit Set', 'sku' => 'DEMO-BIT-SET', 'category' => 'tools', 'unit_cost' => 90, 'unit_price' => 185, 'stock_qty' => 10],
            ['name' => 'PPE Kit (crew)', 'sku' => 'DEMO-PPE-CRW', 'category' => 'ppe', 'unit_cost' => 35, 'unit_price' => 78, 'stock_qty' => 30],
            ['name' => 'Demo Labor Hour', 'sku' => 'SVC-DEMO-HR', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Salvage Pull Day', 'sku' => 'SVC-SALV-DAY', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 780, 'stock_qty' => 20],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Soto', 'email' => 'elena@valleygc.example', 'phone' => '(602) 555-3301', 'company' => 'Valley Peak GC', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85004', 'address' => '1 N Central Ave'],
            ['name' => 'Marcus Quinn', 'email' => 'marcus@tempelofts.example', 'phone' => '(480) 555-3310', 'company' => 'Tempe Lofts LLC', 'city' => 'Tempe', 'state' => 'AZ', 'zip' => '85281', 'address' => '550 S Mill Ave'],
            ['name' => 'Priya Nair', 'email' => 'priya@mesaretail.example', 'phone' => '(480) 555-3399', 'company' => 'Mesa Retail Partners', 'city' => 'Mesa', 'state' => 'AZ', 'zip' => '85201', 'address' => '200 W Main St'],
            ['name' => 'Jon Hale', 'email' => 'jon.hale@example.com', 'phone' => '(480) 555-3388', 'company' => null, 'city' => 'Scottsdale', 'state' => 'AZ', 'zip' => '85251', 'address' => '7373 E Doubletree Ranch Rd'],
            ['name' => 'Amina Cole', 'email' => 'amina@desertfacilities.example', 'phone' => '(602) 555-3377', 'company' => 'Desert Facilities Mgmt', 'city' => 'Phoenix', 'state' => 'AZ', 'zip' => '85016', 'address' => '2425 E Camelback Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Office TI strip-out — Central', 'service_type' => 'strip', 'status' => 'scheduled', 'sq_ft' => 18000, 'quoted_amount' => 28500],
            ['customer' => 1, 'title' => 'Loft soft demo — Tempe', 'service_type' => 'strip', 'status' => 'in_progress', 'sq_ft' => 9200, 'quoted_amount' => 16400],
            ['customer' => 2, 'title' => 'Retail pad concrete break', 'service_type' => 'concrete', 'status' => 'quoted', 'sq_ft' => 4500, 'quoted_amount' => 9800],
            ['customer' => 3, 'title' => 'Garage addition teardown', 'service_type' => 'structural', 'status' => 'completed', 'sq_ft' => 1200, 'quoted_amount' => 7200, 'final_amount' => 7100],
            ['customer' => 4, 'title' => 'Campus wing haul-off', 'service_type' => 'haul', 'status' => 'invoiced', 'sq_ft' => 22000, 'quoted_amount' => 18600, 'final_amount' => 18600],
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
                    'notes' => 'Seeded demo job for Breakline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.60/100), 2) : 0,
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
            ['title' => 'Walk-through — Valley Peak'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'site_visit',
                'starts_at' => now()->addDays(1)->setTime(8, 0),
                'ends_at' => now()->addDays(1)->setTime(9, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Soft demo start — Tempe Lofts'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'mobilize',
                'starts_at' => now()->addDays(2)->setTime(6, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'When Soft Demo Saves the Schedule',
                'excerpt' => 'Strip finishes before hard break so GCs start clean.',
                'cover' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80',
                'body' => "Breakline sequences salvage and soft demo first so dust and debris do not trap new trades.",
            ],
            [
                'title' => 'Haul Tickets Belong on the Job',
                'excerpt' => 'Load counts beat truck-cab memory.',
                'cover' => 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every roll-off day is logged against the quote so change orders stay honest.",
            ],
            [
                'title' => 'Concrete Break Without Mystery Rebar',
                'excerpt' => 'Photograph and separate before tip.',
                'cover' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80',
                'body' => "We document slab thickness and rebar so recycle yards and owners know what left the site.",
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
            ['category' => 'issues', 'title' => 'Dust escaping a strip-out zone', 'body' => "1. Pause cutting.
2. Reseal poly and negative air if used.
3. Sweep and HEPA before resuming.
4. Note breach on the job card."],
            ['category' => 'issues', 'title' => 'Utility not marked before hard demo', 'body' => "Stop work, call locate, photograph marks, update disconnect checklist, then resume."],
            ['category' => 'guides', 'title' => 'GC prep for demo day', 'body' => "1. Confirm disconnects.
2. Clear access for loaders.
3. Share dumpster placement.
4. List salvage keeps."],
            ['category' => 'guides', 'title' => 'From estimate to haul-off', 'body' => "Walk.
Quote.
Permits.
Mobilize.
Strip.
Break.
Haul.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a demo job.
3. Schedule mobilizations.
4. Track roll-offs and PPE.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero poly but shelf is full', 'body' => "Return kits on completed jobs. Adjust after count. Check open strip-outs holding stock."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
