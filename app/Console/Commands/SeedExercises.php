<?php

namespace App\Console\Commands;

use App\Models\ClassPath;
use App\Models\Exercise;
use App\Models\Routine;
use App\Models\RoutineExercise;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SeedExercises extends Command
{
    protected $signature   = 'progrest:seed-exercises';
    protected $description = 'Seed exercises from ExerciseDB API and build class path routines';

    // Mapping: class path slug → [ day_label => [ target_muscle, ... ] ]
    private array $classPaths = [
        'warrior' => [
            'name'            => 'Warrior',
            'slug'            => 'warrior',
            'description'     => 'The path of raw power and hypertrophy. Based on the legendary Arnold Split.',
            'flavor_text'     => 'Iron bends before the warrior\'s will.',
            'mapped_program'  => 'Arnold Split',
            'icon_emoji'      => '⚔️',
            'total_days'      => 6,
            'days' => [
                ['name' => 'Day 1 — Chest & Back',         'targets' => ['pectorals', 'lats'],        'limit' => 75],
                ['name' => 'Day 2 — Shoulders & Arms',     'targets' => ['delts', 'biceps'],          'limit' => 60],
                ['name' => 'Day 3 — Legs',                 'targets' => ['quads', 'hamstrings'],      'limit' => 70],
                ['name' => 'Day 4 — Chest & Back (Heavy)', 'targets' => ['pectorals', 'upper back'],  'limit' => 75],
                ['name' => 'Day 5 — Shoulders & Arms (Volume)', 'targets' => ['delts', 'triceps'],   'limit' => 60],
                ['name' => 'Day 6 — Legs (Volume)',        'targets' => ['glutes', 'calves'],         'limit' => 65],
            ],
        ],
        'mage' => [
            'name'           => 'Mage',
            'slug'           => 'mage',
            'description'    => 'The path of balance and symmetry. Push Pull Legs — science-backed efficiency.',
            'flavor_text'    => 'Mages shape reality with precision, not brute force.',
            'mapped_program' => 'Push Pull Legs (PPL)',
            'icon_emoji'     => '🔮',
            'total_days'     => 6,
            'days' => [
                ['name' => 'Day 1 — Push',         'targets' => ['pectorals', 'triceps'],   'limit' => 60],
                ['name' => 'Day 2 — Pull',          'targets' => ['lats', 'biceps'],         'limit' => 60],
                ['name' => 'Day 3 — Legs',          'targets' => ['quads', 'hamstrings'],    'limit' => 65],
                ['name' => 'Day 4 — Push (Heavy)',  'targets' => ['pectorals', 'delts'],     'limit' => 65],
                ['name' => 'Day 5 — Pull (Heavy)',  'targets' => ['lats', 'upper back'],     'limit' => 60],
                ['name' => 'Day 6 — Legs (Volume)', 'targets' => ['glutes', 'calves'],       'limit' => 65],
            ],
        ],
        'fighter' => [
            'name'           => 'Fighter',
            'slug'           => 'fighter',
            'description'    => 'Upper/Lower split — strength and athleticism combined.',
            'flavor_text'    => 'A fighter never stops. Four days, full commitment.',
            'mapped_program' => 'Upper/Lower Split',
            'icon_emoji'     => '🥊',
            'total_days'     => 4,
            'days' => [
                ['name' => 'Day 1 — Upper (Strength)', 'targets' => ['pectorals', 'lats', 'delts'], 'limit' => 70],
                ['name' => 'Day 2 — Lower (Strength)', 'targets' => ['quads', 'hamstrings'],         'limit' => 65],
                ['name' => 'Day 3 — Upper (Hypertrophy)', 'targets' => ['biceps', 'triceps'],        'limit' => 60],
                ['name' => 'Day 4 — Lower (Hypertrophy)', 'targets' => ['glutes', 'calves'],         'limit' => 60],
            ],
        ],
        'assassin' => [
            'name'           => 'Assassin',
            'slug'           => 'assassin',
            'description'    => 'Bodyweight mastery. No equipment, no excuses.',
            'flavor_text'    => 'Strike fast. Strike silent. Leave no trace.',
            'mapped_program' => 'Calisthenics Full Body',
            'icon_emoji'     => '🗡️',
            'total_days'     => 3,
            'days' => [
                ['name' => 'Day 1 — Push Dominance',  'targets' => ['pectorals', 'triceps'],   'limit' => 45],
                ['name' => 'Day 2 — Pull Dominance',  'targets' => ['lats', 'biceps'],          'limit' => 45],
                ['name' => 'Day 3 — Legs & Core',     'targets' => ['quads', 'glutes'],         'limit' => 50],
            ],
        ],
        'healer' => [
            'name'           => 'Healer',
            'slug'           => 'healer',
            'description'    => 'Mobility, flexibility, and functional hypertrophy. Train for longevity.',
            'flavor_text'    => 'The body that moves well, lives well.',
            'mapped_program' => 'Mobility + Hypertrophy',
            'icon_emoji'     => '💚',
            'total_days'     => 5,
            'days' => [
                ['name' => 'Day 1 — Upper Mobility & Pull',  'targets' => ['lats', 'upper back'],    'limit' => 55],
                ['name' => 'Day 2 — Lower Mobility & Legs',  'targets' => ['hamstrings', 'glutes'],  'limit' => 55],
                ['name' => 'Day 3 — Full Body Flow',         'targets' => ['spine', 'abs'],           'limit' => 50],
                ['name' => 'Day 4 — Upper Push & Shoulders', 'targets' => ['pectorals', 'delts'],    'limit' => 55],
                ['name' => 'Day 5 — Lower Strength & Core',  'targets' => ['quads', 'abs'],          'limit' => 55],
            ],
        ],
    ];

    public function handle(): int
    {
        $apiKey = config('services.rapidapi.key');

        if (empty($apiKey) || $apiKey === 'your_rapidapi_key_here') {
            $this->error('RAPIDAPI_KEY is not set in your .env file.');
            $this->line('Get a free key at: https://rapidapi.com/justin-WFnsXH_t6/api/exercisedb');
            return self::FAILURE;
        }

        $this->info('Fetching exercises from ExerciseDB API...');

        // Fetch all exercises (limit 1300 covers the full DB)
        $response = Http::withHeaders([
            'X-RapidAPI-Key'  => $apiKey,
            'X-RapidAPI-Host' => 'exercisedb.p.rapidapi.com',
        ])->get('https://exercisedb.p.rapidapi.com/exercises', ['limit' => 1300, 'offset' => 0]);

        if (!$response->successful()) {
            $this->error('Failed to fetch from ExerciseDB: ' . $response->status());
            $this->warn('Falling back to seeding with placeholder exercises...');
            $this->seedFallback();
            return self::SUCCESS;
        }

        $exercises = $response->json();
        $this->info('Fetched ' . count($exercises) . ' exercises. Upserting to DB...');
        $bar = $this->output->createProgressBar(count($exercises));

        foreach ($exercises as $ex) {
            Exercise::updateOrCreate(
                ['external_id' => $ex['id']],
                [
                    'name'          => $ex['name'],
                    'body_part'     => $ex['bodyPart'] ?? null,
                    'target_muscle' => $ex['target'] ?? null,
                    'equipment'     => $ex['equipment'] ?? null,
                    'gif_url'       => $ex['gifUrl'] ?? null,
                    'instructions'  => $ex['instructions'] ?? [],
                    'category'      => $ex['secondaryMuscles'][0] ?? null,
                ]
            );
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Building class paths and routines...');

        foreach ($this->classPaths as $pathData) {
            $classPath = ClassPath::updateOrCreate(
                ['slug' => $pathData['slug']],
                [
                    'name'           => $pathData['name'],
                    'description'    => $pathData['description'],
                    'flavor_text'    => $pathData['flavor_text'],
                    'mapped_program' => $pathData['mapped_program'],
                    'icon_emoji'     => $pathData['icon_emoji'],
                    'total_days'     => $pathData['total_days'],
                ]
            );

            foreach ($pathData['days'] as $dayIndex => $day) {
                $routine = Routine::updateOrCreate(
                    ['class_path_id' => $classPath->id, 'day_number' => $dayIndex + 1],
                    [
                        'name'               => $day['name'],
                        'time_limit_minutes' => $day['limit'],
                        'user_id'            => null,
                    ]
                );

                // Clear existing exercises for this routine
                RoutineExercise::where('routine_id', $routine->id)->delete();

                $order = 0;
                foreach ($day['targets'] as $target) {
                    $found = Exercise::where('target_muscle', 'like', "%{$target}%")
                        ->inRandomOrder()
                        ->take(3)
                        ->get();

                    foreach ($found as $exercise) {
                        RoutineExercise::create([
                            'routine_id'   => $routine->id,
                            'exercise_id'  => $exercise->id,
                            'sets'         => 3,
                            'reps'         => 10,
                            'rest_seconds' => 60,
                            'order_index'  => $order++,
                        ]);
                    }
                }

                $this->line("  ✓ {$classPath->name} — {$day['name']} ({$order} exercises)");
            }
        }

        $this->info('✅ All class paths and routines seeded successfully!');
        return self::SUCCESS;
    }

    private function seedFallback(): void
    {
        // Seed minimal placeholder exercises for local dev without API key
        $placeholders = [
            ['name' => 'Push Up',         'body_part' => 'chest',     'target_muscle' => 'pectorals',   'equipment' => 'body weight'],
            ['name' => 'Pull Up',          'body_part' => 'back',      'target_muscle' => 'lats',        'equipment' => 'body weight'],
            ['name' => 'Squat',            'body_part' => 'upper legs','target_muscle' => 'quads',       'equipment' => 'body weight'],
            ['name' => 'Dumbbell Curl',    'body_part' => 'upper arms','target_muscle' => 'biceps',      'equipment' => 'dumbbell'],
            ['name' => 'Tricep Dip',       'body_part' => 'upper arms','target_muscle' => 'triceps',     'equipment' => 'body weight'],
            ['name' => 'Deadlift',         'body_part' => 'upper legs','target_muscle' => 'hamstrings',  'equipment' => 'barbell'],
            ['name' => 'Overhead Press',   'body_part' => 'shoulders', 'target_muscle' => 'delts',       'equipment' => 'barbell'],
            ['name' => 'Bent Over Row',    'body_part' => 'back',      'target_muscle' => 'upper back',  'equipment' => 'barbell'],
            ['name' => 'Lunge',            'body_part' => 'upper legs','target_muscle' => 'glutes',      'equipment' => 'body weight'],
            ['name' => 'Plank',            'body_part' => 'waist',     'target_muscle' => 'abs',         'equipment' => 'body weight'],
            ['name' => 'Calf Raise',       'body_part' => 'lower legs','target_muscle' => 'calves',      'equipment' => 'body weight'],
            ['name' => 'Lat Pulldown',     'body_part' => 'back',      'target_muscle' => 'lats',        'equipment' => 'cable'],
        ];

        foreach ($placeholders as $ex) {
            Exercise::firstOrCreate(['name' => $ex['name']], array_merge($ex, [
                'instructions' => ['Perform the exercise with proper form.'],
            ]));
        }

        $this->info('Placeholder exercises seeded. Run with a valid RAPIDAPI_KEY for full exercise data.');
    }
}
