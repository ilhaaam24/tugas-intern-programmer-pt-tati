<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DailyLogController extends Controller
{
    /**
     * Display a listing of user's logs
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === \App\Models\User::ROLE_KEPALA_DINAS) {
            return redirect()->route('dashboard')->with('error', 'Kepala Dinas tidak perlu mengisi log harian.');
        }
        
        $query = $user->logs()->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc');
        
        // Date filter
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }
        
        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $logs = $query->paginate(10)->withQueryString();
        
        return view('logs.index', compact('logs'));
    }

    /**
     * Show the form for creating a new log
     */
    public function create()
    {
        if (Auth::user()->role === \App\Models\User::ROLE_KEPALA_DINAS) {
            abort(403, 'Kepala Dinas tidak perlu mengisi log harian.');
        }
        return view('logs.create');
    }

    /**
     * Store a newly created log
     */
    public function store(Request $request)
    {
        if (Auth::user()->role === \App\Models\User::ROLE_KEPALA_DINAS) {
            abort(403, 'Kepala Dinas tidak perlu mengisi log harian.');
        }

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'catatan' => ['required', 'string', 'min:10'],
        ]);
        
        Auth::user()->logs()->create([
            'tanggal' => $validated['tanggal'],
            'catatan' => $validated['catatan'],
            'status' => DailyLog::STATUS_PENDING,
        ]);
        
        return redirect()
            ->route('logs.index')
            ->with('success', 'Log harian berhasil ditambahkan.');
    }

    /**
     * Display the specified log
     */
    public function show(DailyLog $log)
    {
        $this->authorizeLog($log);
        
        return view('logs.show', compact('log'));
    }

    /**
     * Show the form for editing the log
     */
    public function edit(DailyLog $log)
    {
        if (Auth::user()->role === \App\Models\User::ROLE_KEPALA_DINAS) {
            abort(403, 'Kepala Dinas tidak perlu mengisi log harian.');
        }

        $this->authorizeLog($log);
        
        if (!$log->isPending()) {
            return redirect()
                ->route('logs.index')
                ->with('error', 'Hanya log dengan status pending yang dapat diedit.');
        }
        
        return view('logs.edit', compact('log'));
    }

    /**
     * Update the specified log
     */
    public function update(Request $request, DailyLog $log)
    {
        if (Auth::user()->role === \App\Models\User::ROLE_KEPALA_DINAS) {
            abort(403, 'Kepala Dinas tidak perlu mengisi log harian.');
        }

        $this->authorizeLog($log);
        
        if (!$log->isPending()) {
            return redirect()
                ->route('logs.index')
                ->with('error', 'Hanya log dengan status pending yang dapat diedit.');
        }
        
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'catatan' => ['required', 'string', 'min:10'],
        ]);
        
        $log->update($validated);
        
        return redirect()
            ->route('logs.index')
            ->with('success', 'Log harian berhasil diperbarui.');
    }

    /**
     * Remove the specified log
     */
    public function destroy(DailyLog $log)
    {
        if (Auth::user()->role === \App\Models\User::ROLE_KEPALA_DINAS) {
            abort(403, 'Kepala Dinas tidak perlu mengisi log harian.');
        }

        $this->authorizeLog($log);
        
        if (!$log->isPending()) {
            return redirect()
                ->route('logs.index')
                ->with('error', 'Hanya log dengan status pending yang dapat dihapus.');
        }
        
        $log->delete();
        
        return redirect()
            ->route('logs.index')
            ->with('success', 'Log harian berhasil dihapus.');
    }

    /**
     * Export logs to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->logs()->orderBy('tanggal', 'desc');
        
        // Apply same filters as index
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $logs = $query->get();
        
        $pdf = Pdf::loadView('logs.pdf', compact('user', 'logs'));
        
        $filename = 'log-harian-' . $user->name . '-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    /**
     * Authorize that the log belongs to current user
     */
    private function authorizeLog(DailyLog $log): void
    {
        if ($log->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke log ini.');
        }
    }
}
