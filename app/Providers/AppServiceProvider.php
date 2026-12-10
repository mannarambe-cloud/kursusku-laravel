<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Services\AuditLogger;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        foreach ([Course::class, Participant::class, Enrollment::class] as $model) {
            $model::created(function ($item) {
                AuditLogger::write('CREATE', $item);
            });

            $model::updated(function ($item) {
                $changed = array_diff(array_keys($item->getChanges()), ['updated_at']);
                if ($changed) {
                    AuditLogger::write(
                        'UPDATE',
                        $item,
                        'Mengubah ' . class_basename($item) . ' #' . $item->getKey()
                        . ' (kolom: ' . implode(', ', $changed) . ')'
                    );
                }
            });

            $model::deleted(function ($item) {
                AuditLogger::write('DELETE', $item);
            });
        }
    }
}
