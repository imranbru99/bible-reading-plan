<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\PlanDay::query()->updateOrCreate(
            ['plan_name' => 'Plan 1'],
            [
                'plan_name' => 'Plan 1',
                'due_on' => '2026-12-02',
                'chapters' => 'Chapters 1',
                'day_no' => 3,
                'read_done' => true,
                'reader' => 'Reader 1',
                'margin' => 'Notes for margin on record 1.'
            ]
        );
        \App\Models\PlanDay::query()->updateOrCreate(
            ['plan_name' => 'Plan 2'],
            [
                'plan_name' => 'Plan 2',
                'due_on' => '2026-12-03',
                'chapters' => 'Chapters 2',
                'day_no' => 7,
                'read_done' => false,
                'reader' => 'Reader 2',
                'margin' => 'Notes for margin on record 2.'
            ]
        );
        \App\Models\PlanDay::query()->updateOrCreate(
            ['plan_name' => 'Plan 3'],
            [
                'plan_name' => 'Plan 3',
                'due_on' => '2026-12-04',
                'chapters' => 'Chapters 3',
                'day_no' => 11,
                'read_done' => true,
                'reader' => 'Reader 3',
                'margin' => 'Notes for margin on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Canonpath Ministry',
                'reach' => 'desk1@bible-reading-plan.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Canonpath Ministry',
                'reach' => 'desk2@bible-reading-plan.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Canonpath Ministry',
                'reach' => 'desk3@bible-reading-plan.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
