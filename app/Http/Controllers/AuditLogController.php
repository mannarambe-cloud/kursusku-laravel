<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::query()
            ->when($request->filled('action'), fn ($query) => $query->where('action', strtoupper($request->action)))
            ->when($request->filled('module'), fn ($query) => $query->where('module', $request->module))
            ->when($request->filled('user'), fn ($query) => $query->where('user_name', 'like', '%' . $request->user . '%'))
            ->latest()->paginate(15)->withQueryString();

        $actions = ['CREATE', 'UPDATE', 'DELETE'];
        $modules = ['Course', 'Participant', 'Enrollment'];

        return view('audit-logs.index', compact('logs', 'actions', 'modules'));
    }
}
