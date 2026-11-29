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
                'phone' => '(303) 555-0239',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@holdridge.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0239',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@holdridge.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0239',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Holdridge Climbing Gym',
            'company_phone' => '(303) 555-0239',
            'company_email' => 'hello@holdridge.example',
            'whatsapp' => '13035550239',
            'service_area' => 'Boulder, Longmont, Louisville & Front Range foothills',
            'tax_rate' => '8.845',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Rental Climbing Shoes', 'sku' => 'CLIMB-SHOE-R', 'category' => 'rental', 'unit_cost' => 18, 'unit_price' => 8, 'stock_qty' => 60],
            ['name' => 'Rental Harness', 'sku' => 'CLIMB-HAR-R', 'category' => 'rental', 'unit_cost' => 22, 'unit_price' => 6, 'stock_qty' => 45],
            ['name' => 'Belay Device Rental', 'sku' => 'CLIMB-BELAY-R', 'category' => 'rental', 'unit_cost' => 12, 'unit_price' => 4, 'stock_qty' => 40],
            ['name' => 'Chalk Bag Retail', 'sku' => 'RETAIL-CHALK-1', 'category' => 'retail', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 80],
            ['name' => 'Day Pass Wristband', 'sku' => 'OPS-PASS-1', 'category' => 'ops', 'unit_cost' => 1, 'unit_price' => 0, 'stock_qty' => 500],
            ['name' => 'Route Hold Assortment', 'sku' => 'SET-HOLD-50', 'category' => 'setting', 'unit_cost' => 120, 'unit_price' => 0, 'stock_qty' => 10],
            ['name' => 'Belay Clinic Seat', 'sku' => 'SVC-BELAY-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Youth Practice Block', 'sku' => 'SVC-YOUTH-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 85, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Ortiz', 'email' => 'lena@boulderuni.example', 'phone' => '(303) 555-4601', 'company' => 'CU Boulder Outing Club', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1600 Pleasant St'],
            ['name' => 'Chris Hale', 'email' => 'chris@longmontrec.example', 'phone' => '(303) 555-4610', 'company' => 'Longmont Rec Sports', 'city' => 'Longmont', 'state' => 'CO', 'zip' => '80501', 'address' => '1200 Hover Rd'],
            ['name' => 'Maya Singh', 'email' => 'maya.louisville@example.com', 'phone' => '(303) 555-4699', 'company' => null, 'city' => 'Louisville', 'state' => 'CO', 'zip' => '80027', 'address' => '800 W South Boulder Rd'],
            ['name' => 'Owen Briggs', 'email' => 'owen@foothillspt.example', 'phone' => '(303) 555-4388', 'company' => 'Foothills PT Climb', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80304', 'address' => '2900 Valmont Rd'],
            ['name' => 'Tara Kim', 'email' => 'tara@ncarfamilies.example', 'phone' => '(303) 555-4377', 'company' => 'NCAR Family Club', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80305', 'address' => '1850 Table Mesa Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Outing club belay clinic', 'service_type' => 'belay', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 810],
            ['customer' => 1, 'title' => 'Longmont youth team season', 'service_type' => 'youth', 'status' => 'in_progress', 'sq_ft' => 22, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Lead lane orientation', 'service_type' => 'lead', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 240],
            ['customer' => 3, 'title' => 'Day pass weekend block', 'service_type' => 'day_pass', 'status' => 'completed', 'sq_ft' => 120, 'quoted_amount' => 2160, 'final_amount' => 2100],
            ['customer' => 4, 'title' => 'Gear rental — PT group', 'service_type' => 'rental', 'status' => 'invoiced', 'sq_ft' => 14, 'quoted_amount' => 280, 'final_amount' => 280],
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
                    'notes' => 'Seeded demo job for Holdridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.845/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.845/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.845/100), 2) : 0,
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
            ['title' => 'Belay clinic — CU Outing Club'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(1)->setTime(17, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Youth practice — Longmont Rec'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'practice',
                'starts_at' => now()->addDays(2)->setTime(16, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Schedule Route Resets',
                'excerpt' => 'Grades should not surprise you.',
                'cover' => 'https://images.unsplash.com/photo-1522163182402-834f871fd8bf?auto=format&fit=crop&w=1200&q=80',
                'body' => "Holdridge publishes reset windows so Boulder climbers plan peak nights.",
            ],
            [
                'title' => 'Belay Quals Without Spreadsheets',
                'excerpt' => 'Skills live on the member record.',
                'cover' => 'https://images.unsplash.com/photo-1564769662533-4f00a87b4056?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clinic completions sync before the next lead attempt.",
            ],
            [
                'title' => 'Rental Gear That Comes Back',
                'excerpt' => 'Scan in, scan out.',
                'cover' => 'https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Harnesses and shoes are inventory-tracked every visit.",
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
            ['category' => 'issues', 'title' => 'Autobelay queue at peak', 'body' => "1. Open overflow lanes.
2. Cap walk-up day passes.
3. Staff the desk with a greeter.
4. Log wait times."],
            ['category' => 'issues', 'title' => 'Missing rental harness', 'body' => "Check return bin, scan last job, adjust inventory, bag spare."],
            ['category' => 'guides', 'title' => 'Belay clinic prep', 'body' => "1. Rope inventory.
2. Device check.
3. Print skill cards.
4. Confirm qual fields in ERP."],
            ['category' => 'guides', 'title' => 'From day pass to membership', 'body' => "Orient.
Climb.
Upsell membership.
Invoice.
Assign belay status."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add climbers.
2. Create programs.
3. Schedule clinics.
4. Track rentals and holds.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: programs, inventory, invoices, scheduling.
Staff: desk notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Inventory shows zero chalk bags', 'body' => "Restock retail. Adjust after count. Check open youth kits."],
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
