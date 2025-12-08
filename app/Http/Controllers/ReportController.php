<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class ReportController extends Controller
{
    /* ============================================================
        USER DASHBOARD (Show guest + user reports)
    ============================================================ */
    public function dashboard()
    {
        $userId = Auth::id();

        /* Show guest reports + user's own reports */
        $latestReports = Report::whereNull('user_id')
            ->orWhere('user_id', $userId)
            ->latest()
            ->take(10)
            ->get();

        $total = Report::whereNull('user_id')
            ->orWhere('user_id', $userId)
            ->count();

        $pending = Report::where(function ($q) use ($userId) {
                $q->whereNull('user_id')->orWhere('user_id', $userId);
            })
            ->where('status', 'pending')
            ->count();

        $progress = Report::where(function ($q) use ($userId) {
                $q->whereNull('user_id')->orWhere('user_id', $userId);
            })
            ->where('status', 'in_progress')
            ->count();

        $completed = Report::where(function ($q) use ($userId) {
                $q->whereNull('user_id')->orWhere('user_id', $userId);
            })
            ->where('status', 'completed')
            ->count();

        return view('dashboard', compact(
            'latestReports',
            'total',
            'pending',
            'progress',
            'completed'
        ));
    }


    /* ============================================================
        TRACK REPORTS (User + Guest)
    ============================================================ */
    public function track()
    {
        $reports = Report::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('trackreport', compact('reports'));
    }

    /* ==============================
        VIEW REPORT (AJAX)
    ============================== */
    public function show($id)
    {
        $report = Report::findOrFail($id);

        if ($report->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('reports.partials.view', compact('report'));
    }

    /* ==============================
        EDIT FORM
    ============================== */
    public function edit($id)
    {
        $report = Report::findOrFail($id);

        return response()->json([
            'title'       => $report->title,
            'location'    => $report->location,
            'description' => $report->description,
            'image'       => $report->image ? asset('storage/' . $report->image) : null
        ]);
    }
    /* ==============================
        UPDATE REPORT
    ============================== */
    public function update(Request $request, $id)
    {
        $report = Report::findOrFail($id);

        if ($report->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string',
            'description' => 'required|string',
            'image'       => 'nullable|image|max:4096'
        ]);

        // Update image if provided
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('reports', 'public');
        }

        $report->update($validated);

        return redirect()->route('reports.track')
            ->with('success', 'Report updated successfully.');
    }

    /* ==============================
        DELETE REPORT
    ============================== */
    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        if ($report->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $report->delete();

        return back()->with('success', 'Report deleted successfully.');
    }


    /* ============================================================
        STORE REPORT (User only)
    ============================================================ */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'priority'    => 'required|string',
            'description' => 'required|string',
            'location'    => 'required|string',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reports', 'public');
        }

        Report::create([
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'category'    => $validated['category'],
            'priority'    => $validated['priority'],
            'description' => $validated['description'],
            'location'    => $validated['location'],
            'image'       => $imagePath,
            'status'      => 'pending',
        ]);

        return redirect()->route('reports.track')
            ->with('success', 'Report submitted successfully!');
    }
    public function exportPDF()
    {
        $reports = Report::orderBy('created_at', 'desc')->get();

        $pdf = \PDF::loadView('reports.pdf', compact('reports'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('CIRS_Reports.pdf');
    }

}
