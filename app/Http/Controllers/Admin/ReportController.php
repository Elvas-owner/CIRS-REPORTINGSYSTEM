<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\AdminLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReportStatusChangedMail;

class ReportController extends Controller
{
    /**
     * Display all reports with search + filtering
     */
    public function index(Request $request)
    {
        $query = Report::query();

        // 🔎 Search
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('title', 'LIKE', "%$search%")
                  ->orWhere('location', 'LIKE', "%$search%");
            });
        }

        // 📌 Status Filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(20)->withQueryString();

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Show individual report
     */
    public function show(Report $report)
    {
        AdminLog::create([
            'admin_id' => auth()->id(),
            'action' => "Viewed report #{$report->id}"
        ]);

        return view('admin.reports.show', compact('report'));
    }

    /**
     * ⚡ AJAX Status Update + Email + Logging
     */
    public function updateStatus(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,resolved'
        ]);

        // Update the status
        $report->status = $request->status;
        $report->save();

        // Re-render the Blade component
        $badge = view('components.report-status-badge', [
            'status' => $report->status,
            'id' => $report->id
        ])->render();

        return response()->json([
            'success' => true,
            'badge' => $badge
        ]);
    }



    /**
     * Delete a report
     */
    public function destroy(Report $report)
    {
        AdminLog::create([
            'admin_id' => auth()->id(),
            'action'   => "Deleted report #{$report->id}"
        ]);

        $report->delete();

        return back()->with('success', 'Report deleted.');
    }
}
