<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A heritage list is not a passport'],
            [
                'title' => 'A heritage list is not a passport',
                'happened_on' => 'UNESCO and the unmarked',
                'place' => 'Global',
                'summary' => 'A World Heritage inscription is one list. A family\'s shrine may matter more and be unpublished.',
                'practice' => 'Do not map what people asked you not to map.',
                'source' => 'Heritage ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'No global cure'],
            [
                'title' => 'No global cure',
                'happened_on' => 'Every tradition page',
                'place' => 'Global',
                'summary' => 'This hub does not compare remedies and does not tell anyone what to take.',
                'practice' => 'Culture only.',
                'source' => 'Not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Learn the name'],
            [
                'title' => 'Learn the name',
                'happened_on' => 'One dance',
                'place' => 'Global',
                'summary' => 'If you cannot name the people and the occasion, it is not ready for the desk.',
                'practice' => 'One card.',
                'source' => 'Dance ethics',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Exchange, not extraction'],
            [
                'title' => 'Exchange, not extraction',
                'happened_on' => 'A tandem',
                'place' => 'Two speakers',
                'summary' => 'Each person brings their language. Neither is the content for the other to sell.',
                'practice' => 'Credit the speaker.',
                'source' => 'Language-exchange custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The same moon, three new years'],
            [
                'title' => 'The same moon, three new years',
                'happened_on' => '17 February 2026',
                'place' => 'China, Korea, Vietnam',
                'summary' => 'Spring Festival, Seollal, and Tết can fall on the same moon and still be different meals, clothes, and greetings.',
                'practice' => 'Write three cards or write none.',
                'source' => 'Hong Kong Observatory lunar tables and Beijing\'s 2026 public-holiday notice; Seoul Metropolitan Government, holidays and events for 2026',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Nowruz beside Lent'],
            [
                'title' => 'Nowruz beside Lent',
                'happened_on' => 'March 2026',
                'place' => 'Iran and Catholic Europe',
                'summary' => '21 March is Nowruz. Carnival and Lent are on another calendar. A global planner shows both and does not merge them.',
                'practice' => 'Two columns, two sources.',
                'source' => 'National and church calendars',
            ]
        );
    }
}
