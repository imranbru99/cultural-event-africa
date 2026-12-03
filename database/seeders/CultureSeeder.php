<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Timkat'],
            [
                'title' => 'Timkat',
                'happened_on' => '19 January',
                'place' => 'Ethiopia',
                'summary' => 'Ethiopian Orthodox Epiphany. 2026 is not a Gregorian leap year, so the usual date is 19 January. Tabots are carried to water.',
                'practice' => 'Name the church. This is not a festival of West Africa.',
                'source' => 'Ethiopian calendar custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kaapse Klopse'],
            [
                'title' => 'Kaapse Klopse',
                'happened_on' => '2 January',
                'place' => 'Cape Town',
                'summary' => 'The minstrel parade through the Bo-Kaap and the city. Satin suits and a drum.',
                'practice' => 'It belongs to Cape Town\'s history, including slavery and the Tweede Nuwe Jaar. Do not call it a generic African dance.',
                'source' => 'Cape Town public custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Homowo'],
            [
                'title' => 'Homowo',
                'happened_on' => 'Harvest, by the Ga calendar',
                'place' => 'Accra',
                'summary' => 'The Ga harvest festival. Kpokpoi is the food. The date is set by the Ga traditional council, not by a January planner.',
                'practice' => 'Write Homowo only for Ga families. Do not schedule it for Lagos.',
                'source' => 'Ga custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Eid durbar'],
            [
                'title' => 'Eid durbar',
                'happened_on' => 'The days after Eid',
                'place' => 'Northern Nigerian emirates',
                'summary' => 'Horsemen and the emir\'s procession in cities such as Kano. It is emirate pageantry, not a national dance of Nigeria.',
                'practice' => 'Name the emirate.',
                'source' => 'Emirate custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Umhlanga'],
            [
                'title' => 'Umhlanga',
                'happened_on' => 'Late August or early September',
                'place' => 'Eswatini',
                'summary' => 'The reed dance. The kingdom publishes the week. Unmarried women carry reed.',
                'practice' => 'Use the year\'s royal announcement. Do not invent the day.',
                'source' => 'Eswatini royal calendar',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kora and mbira'],
            [
                'title' => 'Kora and mbira',
                'happened_on' => 'Two instruments',
                'place' => 'Mande worlds and Shona worlds',
                'summary' => 'A kora is a harp-lute of Mande griots. An mbira is a Shona lamellophone. They do not belong on one \'tribal\' track.',
                'practice' => 'Name the people and the player.',
                'source' => 'Instrument families',
            ]
        );
    }
}
