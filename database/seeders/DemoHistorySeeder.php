<?php

namespace Database\Seeders;

use App\Jobs\GenerateWeeklyReportPdfJob;
use App\Models\Exercise;
use App\Models\Routine;
use App\Models\RoutineExercise;
use App\Models\SessionSetLog;
use App\Models\User;
use App\Models\WeeklyReport;
use App\Models\WorkoutSession;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class DemoHistorySeeder extends Seeder
{
    public function run(): void
    {
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $user = User::firstOrCreate(
            ['email' => 'veteran@progrest.app'],
            [
                'name' => 'Jin Woo Ramos',
                'password' => Hash::make('Veteran@12345'),
            ]
        );

        $user->forceFill([
            'age' => 29,
            'gender' => 'male',
            'height_cm' => 178,
            'weight_kg' => 79,
            'fitness_level' => 'intermediate',
            'goal' => 'Maintain a long-term hypertrophy plan while testing reports and email flows.',
            'class_path_id' => null,
            'onboarding_complete' => true,
            'created_at' => now()->subMonths(8),
            'updated_at' => now(),
        ])->saveQuietly();

        if (!$user->hasRole('user')) {
            $user->assignRole($userRole);
        }

        $routines = $this->ensureDemoRoutines($user);
        $photoPath = $this->ensureDemoPhoto($user);

        $this->seedSessions($user, $routines, $photoPath);

        $totalXp = (int) WorkoutSession::where('user_id', $user->id)->sum('xp_earned');
        $user->forceFill([
            'xp' => $totalXp,
            'updated_at' => now(),
        ])->save();

        $this->seedReports($user);

        if ($this->command) {
            $this->command->info('Veteran demo user seeded.');
            $this->command->info('Demo email: veteran@progrest.app');
            $this->command->info('Demo password: Veteran@12345');
            $this->command->info("Demo rank: {$user->fresh()->rank}");
        }
    }

    private function ensureDemoRoutines(User $user): Collection
    {
        $exerciseBlueprints = [
            [
                'name' => 'Barbell Bench Press',
                'body_part' => 'chest',
                'target_muscle' => 'pectorals',
                'equipment' => 'barbell',
            ],
            [
                'name' => 'Seated Cable Row',
                'body_part' => 'back',
                'target_muscle' => 'upper back',
                'equipment' => 'cable',
            ],
            [
                'name' => 'Dumbbell Shoulder Press',
                'body_part' => 'shoulders',
                'target_muscle' => 'delts',
                'equipment' => 'dumbbell',
            ],
            [
                'name' => 'Back Squat',
                'body_part' => 'upper legs',
                'target_muscle' => 'quads',
                'equipment' => 'barbell',
            ],
            [
                'name' => 'Romanian Deadlift',
                'body_part' => 'upper legs',
                'target_muscle' => 'hamstrings',
                'equipment' => 'barbell',
            ],
            [
                'name' => 'Walking Lunge',
                'body_part' => 'upper legs',
                'target_muscle' => 'glutes',
                'equipment' => 'dumbbell',
            ],
        ];

        $exercises = collect();
        foreach ($exerciseBlueprints as $blueprint) {
            $exercise = Exercise::firstOrCreate(
                ['name' => $blueprint['name']],
                array_merge($blueprint, [
                    'instructions' => ['Focus on controlled reps and consistent technique.'],
                    'category' => 'seeded-demo',
                ])
            );

            $exercises->put($exercise->name, $exercise);
        }

        $routineBlueprints = [
            [
                'name' => 'Veteran Upper Forge',
                'time_limit_minutes' => 70,
                'exercises' => [
                    ['name' => 'Barbell Bench Press', 'sets' => 3, 'reps' => 8, 'rest_seconds' => 90],
                    ['name' => 'Seated Cable Row', 'sets' => 3, 'reps' => 10, 'rest_seconds' => 75],
                    ['name' => 'Dumbbell Shoulder Press', 'sets' => 3, 'reps' => 10, 'rest_seconds' => 60],
                ],
            ],
            [
                'name' => 'Veteran Lower Engine',
                'time_limit_minutes' => 65,
                'exercises' => [
                    ['name' => 'Back Squat', 'sets' => 3, 'reps' => 8, 'rest_seconds' => 90],
                    ['name' => 'Romanian Deadlift', 'sets' => 3, 'reps' => 10, 'rest_seconds' => 75],
                    ['name' => 'Walking Lunge', 'sets' => 3, 'reps' => 12, 'rest_seconds' => 60],
                ],
            ],
        ];

        return collect($routineBlueprints)->map(function (array $blueprint) use ($user, $exercises) {
            $routine = Routine::updateOrCreate(
                ['user_id' => $user->id, 'name' => $blueprint['name']],
                [
                    'class_path_id' => null,
                    'day_number' => null,
                    'time_limit_minutes' => $blueprint['time_limit_minutes'],
                    'is_quick_session' => false,
                ]
            );

            $keptIds = [];
            foreach ($blueprint['exercises'] as $index => $exerciseConfig) {
                $exercise = $exercises->get($exerciseConfig['name']);
                $routineExercise = RoutineExercise::updateOrCreate(
                    [
                        'routine_id' => $routine->id,
                        'exercise_id' => $exercise->id,
                    ],
                    [
                        'sets' => $exerciseConfig['sets'],
                        'reps' => $exerciseConfig['reps'],
                        'rest_seconds' => $exerciseConfig['rest_seconds'],
                        'order_index' => $index,
                    ]
                );

                $keptIds[] = $routineExercise->id;
            }

            $routine->routineExercises()->whereNotIn('id', $keptIds)->delete();

            return $routine->fresh('routineExercises.exercise');
        });
    }

    private function ensureDemoPhoto(User $user): string
    {
        $relativePath = "sessions/{$user->id}/demo-veteran.png";

        if (!Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->put(
                $relativePath,
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO7Z6XYAAAAASUVORK5CYII=')
            );
        }

        return $relativePath;
    }

    private function seedSessions(User $user, Collection $routines, string $photoPath): void
    {
        for ($weeksAgo = 23; $weeksAgo >= 0; $weeksAgo--) {
            $weekStart = now()->startOfWeek()->subWeeks($weeksAgo);
            $sessionOffsets = [1, 4];

            foreach ($sessionOffsets as $slot => $dayOffset) {
                $routine = $routines[($weeksAgo + $slot) % $routines->count()];
                $routine->loadMissing('routineExercises.exercise');

                $startedAt = $weekStart->copy()->addDays($dayOffset)->setTime(18 + $slot, 15, 0);
                $completedAt = $startedAt->copy()->addMinutes($routine->time_limit_minutes - 8 - (($weeksAgo + $slot) % 4));
                $durationSeconds = $completedAt->diffInSeconds($startedAt);
                $totalSets = $routine->routineExercises->sum('sets');
                $xpEarned = WorkoutSession::calculateXp(
                    $totalSets,
                    $durationSeconds,
                    $routine->time_limit_minutes,
                    $user->fitness_level
                );
                $calories = WorkoutSession::estimateCalories(
                    $totalSets,
                    $durationSeconds,
                    (float) $user->weight_kg
                );

                $session = WorkoutSession::withoutEvents(function () use (
                    $user,
                    $routine,
                    $startedAt,
                    $completedAt,
                    $durationSeconds,
                    $photoPath,
                    $xpEarned,
                    $totalSets,
                    $calories,
                    $weeksAgo
                ) {
                    $session = WorkoutSession::firstOrNew([
                        'user_id' => $user->id,
                        'routine_id' => $routine->id,
                        'started_at' => $startedAt->toDateTimeString(),
                    ]);

                    $session->forceFill([
                        'completed_at' => $completedAt,
                        'duration_seconds' => $durationSeconds,
                        'photo_path' => $photoPath,
                        'xp_earned' => $xpEarned,
                        'notes' => "Seeded veteran session for long-term report testing (week {$weeksAgo}).",
                        'total_sets_completed' => $totalSets,
                        'calories_burned' => $calories,
                        'created_at' => $completedAt,
                        'updated_at' => $completedAt,
                    ]);

                    $session->timestamps = false;
                    $session->save();

                    return $session;
                });

                $session->setLogs()->delete();

                foreach ($routine->routineExercises as $exerciseIndex => $routineExercise) {
                    for ($setNumber = 1; $setNumber <= $routineExercise->sets; $setNumber++) {
                        SessionSetLog::create([
                            'workout_session_id' => $session->id,
                            'exercise_id' => $routineExercise->exercise_id,
                            'set_number' => $setNumber,
                            'reps_completed' => max(1, $routineExercise->reps - (($exerciseIndex + $setNumber + $weeksAgo) % 2)),
                            'weight_kg' => $this->seedWeightForExercise($routineExercise->exercise->equipment, $exerciseIndex, $setNumber),
                            'skipped' => false,
                            'completed_at' => $completedAt->copy()->subMinutes(($totalSets - $setNumber) + $exerciseIndex),
                        ]);
                    }
                }
            }
        }
    }

    private function seedWeightForExercise(?string $equipment, int $exerciseIndex, int $setNumber): float
    {
        if ($equipment === 'body weight') {
            return 0;
        }

        return 20 + ($exerciseIndex * 12.5) + ($setNumber * 2.5);
    }

    private function seedReports(User $user): void
    {
        for ($weeksAgo = 6; $weeksAgo >= 1; $weeksAgo--) {
            $weekStart = now()->startOfWeek()->subWeeks($weeksAgo);
            $weekEnd = $weekStart->copy()->endOfWeek();
            $stats = WorkoutSession::weeklyStats($user->id, $weekStart, $weekEnd);

            $report = WeeklyReport::withoutEvents(function () use ($user, $weekStart, $weekEnd, $stats) {
                $report = WeeklyReport::firstOrNew([
                    'user_id' => $user->id,
                    'week_start' => $weekStart->toDateString(),
                ]);

                $report->forceFill([
                    'week_end' => $weekEnd->toDateString(),
                    'total_sessions' => $stats['total_sessions'],
                    'total_xp_earned' => $stats['total_xp'],
                    'total_sets' => $stats['total_sets'],
                    'total_calories' => $stats['total_calories'],
                    'avg_session_duration_seconds' => $stats['avg_duration_seconds'],
                    'created_at' => $weekEnd,
                    'updated_at' => $weekEnd,
                ]);

                $report->timestamps = false;
                $report->save();

                return $report;
            });

            if ($weeksAgo <= 2 && (!$report->pdf_path || !Storage::disk('public')->exists($report->pdf_path))) {
                $report->forceFill([
                    'pdf_path' => null,
                    'qr_code_path' => null,
                    'emailed_at' => null,
                ])->saveQuietly();

                (new GenerateWeeklyReportPdfJob($report->fresh(), false))->handle();
            }
        }
    }
}
