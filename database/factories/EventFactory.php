<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use App\Models\EventCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Event::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('now', '+3 months');
        $endDate = (clone $startDate)->modify('+' . rand(1, 8) . ' hours');
        $eventProfiles = [
            [
                'title' => 'Digital Tourism Innovation Summit',
                'description' => 'A one-day conference for tourism boards, hotel operators, and startup founders focused on digital guest experiences, destination marketing, and data-informed travel services.',
                'location' => 'SMX Convention Center, Pasay City',
            ],
            [
                'title' => 'Product Design Systems Workshop',
                'description' => 'A practical workshop for designers and frontend teams on building scalable design systems, improving accessibility, and aligning product workflows across departments.',
                'location' => 'AIM Conference Center, Makati City',
            ],
            [
                'title' => 'Community Tech Leaders Meetup',
                'description' => 'An evening meetup for engineering leads, founders, and product managers to share lessons on hiring, delivery, and growing healthy tech teams.',
                'location' => 'LaunchGarage, Mandaluyong City',
            ],
            [
                'title' => 'Data Privacy and Compliance Forum',
                'description' => 'A forum covering responsible data practices, incident readiness, and compliance expectations for businesses handling customer and registration data.',
                'location' => 'Cebu IT Park, Cebu City',
            ],
            [
                'title' => 'AI for Operations Bootcamp',
                'description' => 'A hands-on bootcamp for operations and support teams exploring practical AI workflows for ticket handling, knowledge management, and internal reporting.',
                'location' => 'Filinvest Tent, Alabang',
            ],
            [
                'title' => 'Startup Growth Marketing Roundtable',
                'description' => 'A focused roundtable on growth channels, lifecycle campaigns, event-driven acquisition, and how early-stage startups can build sustainable demand engines.',
                'location' => 'The Company, BGC',
            ],
        ];

        $profile = $this->faker->randomElement($eventProfiles);

        return [
            'title' => $profile['title'],
            'description' => $profile['description'],
            'location' => $profile['location'],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'max_capacity' => rand(20, 200),
            'status' => $this->faker->randomElement(['draft', 'published', 'cancelled']),
            'organizer_id' => User::factory(),
            'cover_image' => null,
            'event_category_id' => EventCategory::factory(),
        ];
    }

    /**
     * Indicate that the event is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    /**
     * Indicate that the event is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
        ]);
    }
}
