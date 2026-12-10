<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public static function write(string $action, Model $model, ?string $description = null): void
    {
        $user = Auth::user();
        $module = class_basename($model);
        $label = match ($module) {
            'Course' => $model->name ?? 'Kursus',
            'Participant' => $model->name ?? 'Peserta',
            'Enrollment' => 'Pendaftaran #' . $model->getKey(),
            default => $module . ' #' . $model->getKey(),
        };

        AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? $user?->username ?? 'Pengunjung',
            'role' => $user?->role ?? 'guest',
            'action' => strtoupper($action),
            'module' => $module,
            'record_id' => $model->getKey(),
            'description' => $description ?? (strtoupper($action) . ' ' . $label),
            'ip_address' => request()->ip(),
        ]);
    }
}
