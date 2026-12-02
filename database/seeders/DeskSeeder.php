<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ChesedShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 1'],
            [
                'volunteer' => 'Volunteer 1',
                'shift_on' => '2026-12-02',
                'duty' => 'kiddush',
                'shul_name' => 'Shul 1',
                'confirmed' => true,
                'hours' => 3,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\ChesedShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 2'],
            [
                'volunteer' => 'Volunteer 2',
                'shift_on' => '2026-12-03',
                'duty' => 'greeting',
                'shul_name' => 'Shul 2',
                'confirmed' => false,
                'hours' => 7,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\ChesedShift::query()->updateOrCreate(
            ['volunteer' => 'Volunteer 3'],
            [
                'volunteer' => 'Volunteer 3',
                'shift_on' => '2026-12-04',
                'duty' => 'torah lift',
                'shul_name' => 'Shul 3',
                'confirmed' => true,
                'hours' => 11,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Chesedrota Shul',
                'reach' => 'desk1@synagogue-volunteer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Chesedrota Shul',
                'reach' => 'desk2@synagogue-volunteer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Chesedrota Shul',
                'reach' => 'desk3@synagogue-volunteer.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
