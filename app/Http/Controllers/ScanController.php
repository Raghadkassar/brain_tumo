<?php

namespace App\Http\Controllers;

use App\Models\Scan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ScanController extends Controller
{
    /**
     * Display scan history
     */
    public function history(Request $request)
    {
        $query = Scan::where('user_id', Auth::id())
                    ->orderBy('diagnosis_date', 'desc');

        // Apply filters if provided
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('type') && $request->type != 'all') {
            $query->where('predicted_class', $request->type);
        }

        // Apply sorting
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'oldest':
                    $query->orderBy('diagnosis_date', 'asc');
                    break;
                case 'confidence':
                    $query->orderBy('confidence', 'desc');
                    break;
                default: // newest
                    $query->orderBy('diagnosis_date', 'desc');
            }
        }

        $scans = $query->paginate(12);

        return view('scans.history', compact('scans'));
    }

    /**
     * Display a specific scan
     */
    public function show($id)
    {
        $scan = Scan::where('id', $id)
                   ->where('user_id', Auth::id())
                   ->firstOrFail();

        return view('scans.show', compact('scan'));
    }

    /**
     * Delete a scan
     */
    public function destroy($id)
    {
        $scan = Scan::where('id', $id)
                   ->where('user_id', Auth::id())
                   ->firstOrFail();

        // Delete the image file if it exists
        if ($scan->image_path && Storage::disk('public')->exists($scan->image_path)) {
            Storage::disk('public')->delete($scan->image_path);
        }

        $scan->delete();

        return redirect()->route('scans.history')
                        ->with('success', 'Scan deleted successfully.');
    }

    /**
     * Update scan status (for admin or doctor review)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,reviewed,confirmed',
            'doctor_notes' => 'nullable|string'
        ]);

        $scan = Scan::where('id', $id)
                   ->where('user_id', Auth::id())
                   ->firstOrFail();

        $scan->status = $request->status;
        
        if ($request->has('doctor_notes')) {
            $scan->doctor_notes = $request->doctor_notes;
        }

        $scan->save();

        return redirect()->back()
                        ->with('success', 'Scan status updated successfully.');
    }
}
