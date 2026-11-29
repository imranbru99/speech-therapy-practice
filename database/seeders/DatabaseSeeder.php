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
                'phone' => '(503) 555-0148',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearpathspeech.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0148',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'therapists@clearpathspeech.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0148',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearpath Speech Collective',
            'company_phone' => '(503) 555-0148',
            'company_email' => 'hello@clearpathspeech.example',
            'whatsapp' => '15035550148',
            'service_area' => 'Portland, Beaverton, Lake Oswego & greater metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Speech Evaluation', 'sku' => 'ST-EVAL', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 285, 'stock_qty' => 999],
            ['name' => 'Therapy Session (45m)', 'sku' => 'ST-SESS', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 125, 'stock_qty' => 999],
            ['name' => 'AAC Coaching Hour', 'sku' => 'ST-AAC', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Voice Therapy Session', 'sku' => 'ST-VOICE', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Home Practice Kit', 'sku' => 'SUP-HOME', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 24, 'stock_qty' => 120],
            ['name' => 'Articulation Card Deck', 'sku' => 'SUP-ART', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 80],
            ['name' => 'AAC Modeling Binder', 'sku' => 'SUP-AAC', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 32, 'stock_qty' => 40],
            ['name' => 'School Collab Consult', 'sku' => 'ST-SCH', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 175, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '210 NW 11th Ave'],
            ['name' => 'Jordan Blake', 'email' => 'jordan@lakeoswegofamilies.org', 'phone' => '(503) 555-3310', 'company' => 'Lake Oswego Families', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
            ['name' => 'Priya Nair', 'email' => 'ops@beavertonschools.example', 'phone' => '(503) 555-3399', 'company' => 'Beaverton Partner Schools', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '1650 SW Merlo Dr'],
            ['name' => 'Eli Torres', 'email' => 'eli.torres@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '120 SE Morrison St'],
            ['name' => 'Hannah Cho', 'email' => 'hannah@pearldistrictcare.com', 'phone' => '(503) 555-3177', 'company' => 'Pearl District Care Co', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Couch St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Pediatric speech — Maya child', 'service_type' => 'pediatric', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 1500],
            ['customer' => 1, 'title' => 'Articulation plan — LO family', 'service_type' => 'artic', 'status' => 'in_progress', 'sq_ft' => 16, 'quoted_amount' => 2000],
            ['customer' => 2, 'title' => 'AAC coaching — school partner', 'service_type' => 'aac', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 1200],
            ['customer' => 3, 'title' => 'Voice therapy — professional', 'service_type' => 'voice', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 1350, 'final_amount' => 1320],
            ['customer' => 4, 'title' => 'Fluency therapy — teen', 'service_type' => 'fluency', 'status' => 'invoiced', 'sq_ft' => 14, 'quoted_amount' => 1750, 'final_amount' => 1700],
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
                    'notes' => 'Seeded demo job for Clearpath ERP.',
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
            ['title' => 'Eval — Maya Chen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'eval',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'AAC coaching — Priya partner'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'aac',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What a Good Speech Goal Looks Like at Home',
                'excerpt' => 'If caregivers cannot run it after dinner, it is not finished.',
                'cover' => 'https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearpath writes goals with cues, frequency, and a one-line success check families understand.",
            ],
            [
                'title' => 'AAC Modeling Without Overwhelm',
                'excerpt' => 'Start with a few high-value phrases, not the whole vocabulary grid.',
                'cover' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80',
                'body' => "We coach partners to model during meals and transitions first.",
            ],
            [
                'title' => 'When to Re-Evaluate Articulation Progress',
                'excerpt' => 'Plateaus deserve a plan change, not more of the same worksheet.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Charts show sound accuracy so we adjust targets before motivation drops.",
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
            ['category' => 'issues', 'title' => 'Child refuses home practice', 'body' => "1. Shorten the drill to 3 minutes.
2. Pair with a preferred activity.
3. Review cues with the therapist.
4. Log attempts on the case note."],
            ['category' => 'issues', 'title' => 'Authorization ending soon', 'body' => "Check remaining visits, request renewal docs early, and pause non-urgent add-ons until approval lands."],
            ['category' => 'guides', 'title' => 'Prep for a speech evaluation', 'body' => "1. List concerns with examples.
2. Bring school notes if any.
3. Note languages spoken at home.
4. Arrive 10 minutes early."],
            ['category' => 'guides', 'title' => 'From eval to weekly therapy', 'body' => "Eval.
Plan of care.
Auth if needed.
Schedule blocks.
Home kit issued.
Progress review."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a therapy case.
3. Schedule sessions.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Home kit shows zero but shelves have decks', 'body' => "Return kits on completed cases. Adjust stock after count. Check open jobs still holding supplies."],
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
