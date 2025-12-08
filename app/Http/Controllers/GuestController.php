<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    // -------------------------
    // DASHBOARD (all reports)
    // -------------------------
    public function dashboard()
    {
        return view('guest.dashboard', [
            'totalReports'      => Report::count(),
            'pendingReports'    => Report::where('status', 'pending')->count(),
            'inProgressReports' => Report::where('status', 'in_progress')->count(),
            'completedReports'  => Report::where('status', 'completed')->count(),
            'reports'           => Report::latest()->take(10)->get(),
        ]);
    }

    // -------------------------
    // SUBMIT REPORT FORM
    // -------------------------
    public function submit()
    {
        return view('guest.submit');
    }

    // -------------------------
    // STORE NEW GUEST REPORT
    // -------------------------
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'nullable|string|max:120',
            'priority'    => 'nullable|string|max:50',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
            'image'       => 'nullable|image|max:4096',
        ]);

        // Create persistent guest token if not yet created
        if (!session()->has('guest_token')) {
            session(['guest_token' => bin2hex(random_bytes(16))]);
        }

        $token = session('guest_token');

        // Save image if uploaded
        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('reports', 'public')
            : null;

        Report::create([
            'user_id'     => null,
            'guest_token' => $token,
            'title'       => $validated['title'],
            'category'    => $validated['category'] ?? null,
            'priority'    => $validated['priority'] ?? null,
            'description' => $validated['description'],
            'location'    => $validated['location'],
            'image'       => $imagePath,
            'status'      => 'pending',
        ]);

        return redirect()->route('guest.track')->with('success', 'Report submitted successfully!');
    }

    // -------------------------
    // TRACK PAGE — SHOW ONLY THIS GUEST'S REPORTS
    // -------------------------
    public function track()
    {
        if (!session()->has('guest_token')) {
            return view('guest.track', ['reports' => collect()]);
        }

        $token = session('guest_token');

        $reports = Report::where('guest_token', $token)
                          ->orderBy('created_at', 'desc')
                          ->get();

        return view('guest.track', compact('reports'));
    }

    // -------------------------
    // EDIT PAGE
    // -------------------------
    public function edit(Report $report)
    {
        if ($report->guest_token !== session('guest_token')) {
            abort(403);
        }

        return view('guest.edit', compact('report'));
    }

    // -------------------------
    // UPDATE REPORT
    // -------------------------
    public function update(Request $request, Report $report)
    {
        if ($report->guest_token !== session('guest_token')) {
            abort(403);
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'location'    => 'required|string|max:255',
            'category'    => 'nullable|string|max:120',
            'priority'    => 'nullable|string|max:50',
            'image'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $report->image = $request->file('image')->store('reports', 'public');
        }

        $report->update($validated);

        return redirect()->route('guest.track')->with('success', 'Report updated successfully!');
    }

    // -------------------------
    // DELETE REPORT
    // -------------------------
    public function delete(Report $report)
    {
        if ($report->guest_token !== session('guest_token')) {
            abort(403);
        }

        $report->delete();

        return back()->with('success', 'Report deleted.');
    }
}
