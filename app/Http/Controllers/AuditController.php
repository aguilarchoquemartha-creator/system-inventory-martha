<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audit;
use App\Models\User;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = Audit::with('user')->latest();

        // Filtros
        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }

        if ($request->has('table') && $request->table) {
            $query->where('table_name', $request->table);
        }

        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $audits = $query->paginate(50);

        // Datos para filtros
        $actions = Audit::select('action')->distinct()->pluck('action');
        $tables = Audit::select('table_name')->distinct()->pluck('table_name');
        $users = User::orderBy('name')->get();

        return view('audit.index', compact('audits', 'actions', 'tables', 'users'));
    }

    /**
     * Show detailed audit information
     */
    public function show(Audit $audit)
    {
        $audit->load('user');

        return view('audit.show', compact('audit'));
    }
}
