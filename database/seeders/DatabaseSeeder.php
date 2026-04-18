<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\EventCategory;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Report;
use App\Enums\Role;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // First run role/permission seeder
        $this->call(RolePermissionSeeder::class);

        // Create admin user
        $admin = User::updateOrCreate([
            'email' => 'admin@eventflow.test',
        ], [
            'name' => 'Admin User',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole(Role::Admin->value);

        // Create 2 organizers
        $organizers = [];
        $organizerProfiles = [
            ['name' => 'Alyssa Reyes', 'email' => 'organizer1@eventflow.test'],
            ['name' => 'Daniel Cruz', 'email' => 'organizer2@eventflow.test'],
        ];

        foreach ($organizerProfiles as $organizerProfile) {
            $organizer = User::updateOrCreate([
                'email' => $organizerProfile['email'],
            ], [
                'name' => $organizerProfile['name'],
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);
            $organizer->assignRole(Role::Organizer->value);
            $organizers[] = $organizer;
        }

        // Create 5 attendees
        $attendees = [];
        $attendeeProfiles = [
            ['name' => 'Mark Lloyd Aleria', 'email' => 'attendee1@eventflow.test'],
            ['name' => 'Camille Santos', 'email' => 'attendee2@eventflow.test'],
            ['name' => 'Joshua Lim', 'email' => 'attendee3@eventflow.test'],
            ['name' => 'Patricia Gomez', 'email' => 'attendee4@eventflow.test'],
            ['name' => 'Rafael Mendoza', 'email' => 'attendee5@eventflow.test'],
        ];

        foreach ($attendeeProfiles as $attendeeProfile) {
            $attendee = User::updateOrCreate([
                'email' => $attendeeProfile['email'],
            ], [
                'name' => $attendeeProfile['name'],
                'email_verified_at' => now(),
                'password' => Hash::make('password'),
            ]);
            $attendee->assignRole(Role::Attendee->value);
            $attendees[] = $attendee;
        }

        // Create 3 event categories
        $categories = ['Conference', 'Workshop', 'Meetup'];
        foreach ($categories as $cat) {
            EventCategory::updateOrCreate(['name' => $cat], ['name' => $cat]);
        }

        // Create curated demo events with realistic titles, copy, and locations.
        $eventBlueprints = [
            [
                'title' => 'Digital Tourism Innovation Summit 2026',
                'description' => 'A full-day conference for tourism professionals, startup founders, and destination teams exploring digital booking journeys, smarter visitor engagement, and regional tourism growth opportunities.',
                'location' => 'SMX Convention Center Manila, Pasay City',
                'cover_image' => 'events/digital-tourism-summit.svg',
                'category' => 'Conference',
                'status' => 'published',
                'max_capacity' => 180,
                'start_date' => CarbonImmutable::parse('2026-05-22 09:00:00'),
                'end_date' => CarbonImmutable::parse('2026-05-22 17:30:00'),
                'organizer_index' => 0,
            ],
            [
                'title' => 'Product Design Systems Workshop',
                'description' => 'A hands-on workshop for designers and frontend teams on creating reusable UI components, improving accessibility, and documenting consistent product decisions across fast-moving teams.',
                'location' => 'AIM Conference Center, Makati City',
                'cover_image' => 'events/product-design-systems-workshop.svg',
                'category' => 'Workshop',
                'status' => 'published',
                'max_capacity' => 60,
                'start_date' => CarbonImmutable::parse('2026-05-30 13:00:00'),
                'end_date' => CarbonImmutable::parse('2026-05-30 18:00:00'),
                'organizer_index' => 1,
            ],
            [
                'title' => 'Community Tech Leaders Meetup',
                'description' => 'An evening meetup for engineering leads, product managers, and startup operators to share practical lessons on delivery, hiring, and building strong team culture.',
                'location' => 'LaunchGarage, Mandaluyong City',
                'cover_image' => 'events/community-tech-leaders-meetup.svg',
                'category' => 'Meetup',
                'status' => 'published',
                'max_capacity' => 75,
                'start_date' => CarbonImmutable::parse('2026-06-06 18:30:00'),
                'end_date' => CarbonImmutable::parse('2026-06-06 21:00:00'),
                'organizer_index' => 0,
            ],
            [
                'title' => 'Data Privacy and Compliance Forum',
                'description' => 'A focused forum for operations, legal, and IT teams covering data retention, incident response, and compliance expectations for event platforms and customer-facing systems.',
                'location' => 'Cebu IT Park, Cebu City',
                'cover_image' => 'events/data-privacy-compliance-forum.svg',
                'category' => 'Conference',
                'status' => 'draft',
                'max_capacity' => 120,
                'start_date' => CarbonImmutable::parse('2026-06-18 10:00:00'),
                'end_date' => CarbonImmutable::parse('2026-06-18 16:30:00'),
                'organizer_index' => 1,
            ],
            [
                'title' => 'AI for Operations Bootcamp',
                'description' => 'A practical bootcamp for operations and support teams looking to adopt AI-assisted workflows for ticket triage, internal knowledge management, and performance reporting.',
                'location' => 'Filinvest Tent, Alabang',
                'cover_image' => 'events/ai-operations-bootcamp.svg',
                'category' => 'Workshop',
                'status' => 'cancelled',
                'max_capacity' => 90,
                'start_date' => CarbonImmutable::parse('2026-07-03 09:30:00'),
                'end_date' => CarbonImmutable::parse('2026-07-03 16:00:00'),
                'organizer_index' => 0,
            ],
        ];

        $events = [];
        foreach ($eventBlueprints as $eventBlueprint) {
            $event = Event::updateOrCreate([
                'title' => $eventBlueprint['title'],
            ], [
                'description' => $eventBlueprint['description'],
                'location' => $eventBlueprint['location'],
                'start_date' => $eventBlueprint['start_date'],
                'end_date' => $eventBlueprint['end_date'],
                'max_capacity' => $eventBlueprint['max_capacity'],
                'status' => $eventBlueprint['status'],
                'organizer_id' => $organizers[$eventBlueprint['organizer_index']]->id,
                'event_category_id' => EventCategory::where('name', $eventBlueprint['category'])->value('id'),
                'cover_image' => $eventBlueprint['cover_image'],
            ]);
            $events[] = $event;
        }

        // Create realistic registrations tied to the curated events.
        $registrationBlueprints = [
            ['event' => 'Digital Tourism Innovation Summit 2026', 'attendee' => 'attendee1@eventflow.test', 'status' => 'confirmed', 'registered_at' => CarbonImmutable::parse('2026-04-28 10:15:00')],
            ['event' => 'Digital Tourism Innovation Summit 2026', 'attendee' => 'attendee2@eventflow.test', 'status' => 'confirmed', 'registered_at' => CarbonImmutable::parse('2026-04-29 14:30:00')],
            ['event' => 'Digital Tourism Innovation Summit 2026', 'attendee' => 'attendee3@eventflow.test', 'status' => 'pending', 'registered_at' => CarbonImmutable::parse('2026-05-02 09:20:00')],
            ['event' => 'Digital Tourism Innovation Summit 2026', 'attendee' => 'attendee4@eventflow.test', 'status' => 'cancelled', 'registered_at' => CarbonImmutable::parse('2026-05-03 16:10:00')],
            ['event' => 'Product Design Systems Workshop', 'attendee' => 'attendee1@eventflow.test', 'status' => 'confirmed', 'registered_at' => CarbonImmutable::parse('2026-05-05 11:00:00')],
            ['event' => 'Product Design Systems Workshop', 'attendee' => 'attendee5@eventflow.test', 'status' => 'confirmed', 'registered_at' => CarbonImmutable::parse('2026-05-06 08:45:00')],
            ['event' => 'Product Design Systems Workshop', 'attendee' => 'attendee3@eventflow.test', 'status' => 'pending', 'registered_at' => CarbonImmutable::parse('2026-05-08 13:25:00')],
            ['event' => 'Community Tech Leaders Meetup', 'attendee' => 'attendee2@eventflow.test', 'status' => 'confirmed', 'registered_at' => CarbonImmutable::parse('2026-05-10 18:05:00')],
            ['event' => 'Community Tech Leaders Meetup', 'attendee' => 'attendee4@eventflow.test', 'status' => 'confirmed', 'registered_at' => CarbonImmutable::parse('2026-05-11 09:40:00')],
            ['event' => 'Community Tech Leaders Meetup', 'attendee' => 'attendee5@eventflow.test', 'status' => 'pending', 'registered_at' => CarbonImmutable::parse('2026-05-13 15:50:00')],
            ['event' => 'Data Privacy and Compliance Forum', 'attendee' => 'attendee3@eventflow.test', 'status' => 'pending', 'registered_at' => CarbonImmutable::parse('2026-05-15 10:00:00')],
            ['event' => 'AI for Operations Bootcamp', 'attendee' => 'attendee2@eventflow.test', 'status' => 'cancelled', 'registered_at' => CarbonImmutable::parse('2026-05-18 12:30:00')],
        ];

        Registration::withoutEvents(function () use ($registrationBlueprints): void {
            foreach ($registrationBlueprints as $registrationBlueprint) {
                Registration::updateOrCreate([
                    'event_id' => Event::where('title', $registrationBlueprint['event'])->value('id'),
                    'user_id' => User::where('email', $registrationBlueprint['attendee'])->value('id'),
                ], [
                    'status' => $registrationBlueprint['status'],
                    'qr_code_path' => null,
                    'registered_at' => $registrationBlueprint['registered_at'],
                ]);
            }
        });

        // Seed a few realistic report history entries for the admin dashboard.
        $reportBlueprints = [
            [
                'generator_email' => 'admin@eventflow.test',
                'report_type' => 'admin_dashboard',
                'file_path' => 'pdfs/reports/admin_dashboard_april_overview.pdf',
                'title' => 'Admin Dashboard Summary',
                'summary' => 'Platform overview report covering total events, active users, and registration trends for April.',
                'created_at' => CarbonImmutable::parse('2026-05-01 08:30:00'),
            ],
            [
                'generator_email' => 'organizer1@eventflow.test',
                'report_type' => 'event_summary',
                'file_path' => 'pdfs/reports/digital_tourism_summit_summary.pdf',
                'title' => 'Digital Tourism Innovation Summit 2026',
                'summary' => 'Event summary showing confirmed, pending, and cancelled registrations for the tourism summit.',
                'created_at' => CarbonImmutable::parse('2026-05-09 17:10:00'),
            ],
            [
                'generator_email' => 'organizer2@eventflow.test',
                'report_type' => 'event_summary',
                'file_path' => 'pdfs/reports/design_systems_workshop_summary.pdf',
                'title' => 'Product Design Systems Workshop',
                'summary' => 'Workshop report highlighting registration status and attendee demand before final confirmation.',
                'created_at' => CarbonImmutable::parse('2026-05-12 14:20:00'),
            ],
        ];

        foreach ($reportBlueprints as $reportBlueprint) {
            $pdf = Pdf::loadHTML('
                <html>
                    <head><meta charset="utf-8"><title>EventFlow Report</title></head>
                    <body style="font-family: DejaVu Sans, sans-serif; color: #111827;">
                        <h1 style="color: #0891b2;">'.$reportBlueprint['title'].'</h1>
                        <p><strong>Report Type:</strong> '.ucwords(str_replace('_', ' ', $reportBlueprint['report_type'])).'</p>
                        <p>'.$reportBlueprint['summary'].'</p>
                        <p style="margin-top: 32px; color: #6b7280;">Generated for EventFlow demo data.</p>
                    </body>
                </html>
            ');

            Storage::disk('public')->put($reportBlueprint['file_path'], $pdf->output());

            Report::updateOrCreate([
                'file_path' => $reportBlueprint['file_path'],
            ], [
                'generated_by' => User::where('email', $reportBlueprint['generator_email'])->value('id'),
                'report_type' => $reportBlueprint['report_type'],
                'created_at' => $reportBlueprint['created_at'],
                'updated_at' => $reportBlueprint['created_at'],
            ]);
        }
    }
}
