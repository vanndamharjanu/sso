<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuthAuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuthAuditLog::with(['user', 'client'])->latest('created_at');

        if ($request->filled('event')) {
            $query->where('event', $request->query('event'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('identifier_used', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $logs = $query->paginate(50)->withQueryString();

        $events = array_keys(AuthAuditLog::eventLabels());

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'events' => $events,
            'eventLabels' => AuthAuditLog::eventLabels(),
        ]);
    }
}
