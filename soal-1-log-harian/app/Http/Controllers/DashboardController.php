<?php

namespace App\Http\Controllers;

use App\Models\DailyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display dashboard with stats
     */
    public function index()
    {
        $user = Auth::user();
        
        $myTotalLogs = $user->logs()->count();
        $myPendingLogs = $user->logs()->where('status', DailyLog::STATUS_PENDING)->count();
        $myApprovedLogs = $user->logs()->where('status', DailyLog::STATUS_APPROVED)->count();
        $myRejectedLogs = $user->logs()->where('status', DailyLog::STATUS_REJECTED)->count();
        
        $recentLogs = $user->logs()
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        $pendingFromBawahan = 0;
        $bawahanPendingLogs = collect();
        
        if ($user->hasBawahan()) {
            $bawahanIds = $user->bawahan()->pluck('id')->toArray();
            
            $pendingFromBawahan = DailyLog::whereIn('user_id', $bawahanIds)
                ->where('status', DailyLog::STATUS_PENDING)
                ->count();
                
            $bawahanPendingLogs = DailyLog::whereIn('user_id', $bawahanIds)
                ->where('status', DailyLog::STATUS_PENDING)
                ->with('user')
                ->orderBy('tanggal', 'desc')
                ->take(5)
                ->get();
                $totalLogsBawahan = DailyLog::whereIn('user_id', $bawahanIds)->count();
        }
        
        return view('dashboard.index', compact(
            'user',
            'myTotalLogs',
            'myPendingLogs',
            'myApprovedLogs',
            'myRejectedLogs',
            'recentLogs',
            'pendingFromBawahan',
            'bawahanPendingLogs',
            'totalLogsBawahan',
        ));
    }
}
