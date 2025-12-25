<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerificationController extends Controller
{
    /**
     * Display list of subordinates' logs for verification
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        // Use direct subordinates only (strict hierarchy)
        $bawahanIds = $user->bawahan()->pluck('id')->toArray();
        
        $query = DailyLog::whereIn('user_id', $bawahanIds)
            ->with('user')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');
        
        // Filter by status (default to pending)
        $status = $request->get('status', DailyLog::STATUS_PENDING);
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        // Date filter
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }
        
        // Filter by specific bawahan
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        $logs = $query->paginate(10)->withQueryString();
        
        // Get list of subordinates for filter dropdown
        $bawahan = $user->bawahan()->get();
        
        // Get pending count
        $pendingCount = DailyLog::whereIn('user_id', $bawahanIds)
            ->where('status', DailyLog::STATUS_PENDING)
            ->count();
        
        return view('verification.index', compact('logs', 'bawahan', 'pendingCount', 'status'));
    }

    /**
     * Show log details for verification
     */
    public function show(DailyLog $log)
    {
        $this->authorizeVerification($log);
        
        $log->load('user', 'verifier');
        
        return view('verification.show', compact('log'));
    }

    /**
     * Approve a log
     */
    public function approve(DailyLog $log)
    {
        $this->authorizeVerification($log);
        
        if (!$log->isPending()) {
            return redirect()
                ->route('verification.index')
                ->with('error', 'Hanya log dengan status pending yang dapat disetujui.');
        }
        
        $log->update([
            'status' => DailyLog::STATUS_APPROVED,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'catatan_penolakan' => null,
        ]);
        
        return redirect()
            ->route('verification.index')
            ->with('success', 'Log harian berhasil disetujui.');
    }

    /**
     * Reject a log
     */
    public function reject(Request $request, DailyLog $log)
    {
        $this->authorizeVerification($log);
        
        if (!$log->isPending()) {
            return redirect()
                ->route('verification.index')
                ->with('error', 'Hanya log dengan status pending yang dapat ditolak.');
        }
        
        $validated = $request->validate([
            'catatan_penolakan' => ['required', 'string', 'min:10'],
        ]);
        
        $log->update([
            'status' => DailyLog::STATUS_REJECTED,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'catatan_penolakan' => $validated['catatan_penolakan'],
        ]);
        
        return redirect()
            ->route('verification.index')
            ->with('success', 'Log harian berhasil ditolak.');
    }

    /**
     * Authorize that the user can verify this log
     */
    private function authorizeVerification(DailyLog $log): void
    {
        $user = Auth::user();
        // Use direct subordinates only (strict hierarchy)
        // Only direct supervisor can verify
        
        if ($log->user->atasan_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk memverifikasi log ini. Hanya atasan langsung yang dapat melakukan verifikasi.');
        }
    }
}
