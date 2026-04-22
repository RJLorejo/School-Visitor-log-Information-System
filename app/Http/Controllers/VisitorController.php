<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitor;
use App\Models\Visit;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('address', 'like', '%' . $request->search . '%');
            });
        }

        $totalVisitors = Visitor::count();

        $visitors = $query->withCount('visits')->latest()->paginate(10);

        return view('visitors.index', compact('visitors', 'totalVisitors'));
    }

    public function show($id)
    {
        $visitor = Visitor::with('visits')->findOrFail($id);

        $totalVisits = $visitor->visits->count();

        return view('visitors.show', compact('visitor', 'totalVisits'));
    }

    public function edit($id)
    {
        $visitor = Visitor::findOrFail($id);
        return view('visitors.edit', compact('visitor'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required',
            'contact_number' => ['required', 'regex:/^09\d{9}$/'],
            'address' => 'required',
        ]);

        $visitor = Visitor::findOrFail($id);

        $visitor->update([
            'full_name' => $request->full_name,
            'contact_number' => $request->contact_number,
            'address' => $request->address,
            'email' => $request->email,
        ]);

        return redirect()->route('visitors.index')->with('success', 'Visitor updated');
    }

    public function destroy($id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->delete();

        return redirect()->route('visitors.index')->with('success', 'Visitor deleted');
    }
}
