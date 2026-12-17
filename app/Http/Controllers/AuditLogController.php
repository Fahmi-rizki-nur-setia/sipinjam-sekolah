<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->when($request->modul, fn ($q) => $q->where('modul', $request->modul))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('audit-logs.index', compact('logs'));
    }
}
