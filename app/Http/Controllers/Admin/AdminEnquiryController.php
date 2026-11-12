<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AdminEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::with(['product', 'variant']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $s = $request->q;
            $query->where(function($q) use ($s) {
                $q->where('enquiry_number', 'like', "%{$s}%")
                  ->orWhere('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('product_name', 'like', "%{$s}%");
            });
        }

        $enquiries = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();

        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function show(int $id)
    {
        $enquiry = Enquiry::with(['product.images', 'variant'])->findOrFail($id);
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:new,in_progress,quoted,closed',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $enquiry = Enquiry::findOrFail($id);
        $enquiry->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        ActivityLog::log("Updated enquiry {$enquiry->enquiry_number} to {$request->status}", 'Enquiry', $enquiry->id);

        return back()->with('success', 'Enquiry updated successfully.');
    }
}
