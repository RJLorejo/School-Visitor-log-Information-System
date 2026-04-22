<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use App\Models\Visit;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;



class VisitController extends Controller
{
    public function index(Request $request)
    {
        $query = Visit::with('visitor');

        $query = $this->applyFilters($query, $request);

        $visits = $query->latest()->paginate(10)->withQueryString();
        $totalVisits = $query->count();

        return view('visits.index', compact('visits', 'totalVisits'));
    }

    private function applyFilters($query, Request $request)
    {
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('visitor', function ($sub) use ($request) {
                    $sub->where('full_name', 'like', '%' . $request->search . '%')
                        ->orWhere('email', 'like', '%' . $request->search . '%');
                })
                    ->orWhere('person_to_visit', 'like', '%' . $request->search . '%')
                    ->orWhere('purpose', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filter_type == 'day' && $request->date) {
            $query->whereDate('date_of_visit', $request->date);
        }

        if ($request->filter_type == 'week' && $request->date) {
            $start = Carbon::parse($request->date)->startOfWeek();
            $end = Carbon::parse($request->date)->endOfWeek();
            $query->whereBetween('date_of_visit', [$start, $end]);
        }

        if ($request->filter_type == 'month' && $request->month) {
            $date = Carbon::parse($request->month);
            $query->whereMonth('date_of_visit', $date->month)
                ->whereYear('date_of_visit', $date->year);
        }

        if ($request->filter_type == 'year' && $request->year) {
            $query->whereYear('date_of_visit', $request->year);
        }

        if ($request->filter_type == 'range' && $request->start_date && $request->end_date) {
            $query->whereBetween('date_of_visit', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        return $query;
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'contact_number' => ['required', 'regex:/^09\d{9}$/'],
            'address' => 'required',
            'purpose' => 'required',
            'person_to_visit' => 'required',
            'department' => 'required',
        ]);

        $name = strtolower(trim($request->full_name));

        $alreadyInside = Visit::whereHas('visitor', function ($q) use ($name) {
            $q->whereRaw('LOWER(full_name) = ?', [$name]);
        })
            ->where('status', 'checked_in')
            ->exists();

        if ($alreadyInside) {
            return back()->with('error', 'Visitor with this name is already checked in.');
        }

        $visitor = Visitor::whereRaw('LOWER(full_name) = ?', [$name])->first();

        if (!$visitor) {
            $visitor = Visitor::create([
                'full_name' => $request->full_name,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'address' => $request->address
            ]);
        }

        $passcode = 'VIS-' . strtoupper(uniqid());

        Visit::create([
            'visitor_id' => $visitor->id,
            'purpose' => $request->purpose,
            'person_to_visit' => $request->person_to_visit,
            'department' => $request->department,
            'date_of_visit' => now()->toDateString(),
            'time_in' => now(),
            'status' => 'checked_in',

            'passcode' => $passcode,
            'expires_at' => now()->addHours(8)
        ]);


        return redirect()->route('visits.index')->with('success', 'Visitor checked in successfully');
    }

    public function publicStore(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'contact_number' => ['required', 'regex:/^09\d{9}$/'],
            'address' => 'required',
            'purpose' => 'required',
            'person_to_visit' => 'required',
            'department' => 'required',
        ]);

        $name = strtolower(trim($request->full_name));

        $alreadyInside = Visit::whereHas('visitor', function ($q) use ($name) {
            $q->whereRaw('LOWER(full_name) = ?', [$name]);
        })
            ->where('status', 'checked_in')
            ->exists();

        if ($alreadyInside) {
            return back()->with('error', 'Visitor with this name is already checked in.');
        }

        $visitor = Visitor::whereRaw('LOWER(full_name) = ?', [$name])->first();

        if (!$visitor) {
            $visitor = Visitor::create([
                'full_name' => $request->full_name,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'address' => $request->address
            ]);
        }

        $passcode = 'VIS-' . strtoupper(uniqid());

        $visit = Visit::create([
            'visitor_id' => $visitor->id,
            'purpose' => $request->purpose,
            'person_to_visit' => $request->person_to_visit,
            'department' => $request->department,
            'date_of_visit' => now()->toDateString(),
            'time_in' => now(),
            'status' => 'checked_in',
            'passcode' => $passcode,
            'expires_at' => now()->addHours(12)
        ]);

        return redirect()->route('visitor.success', $visit->id);
    }

    public function create()
    {
        return view('visits.create');
    }

    public function edit($id)
    {
        $visit = Visit::with('visitor')->findOrFail($id);
        return view('visits.edit', compact('visit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'full_name' => 'required',
            'contact_number' => ['required', 'regex:/^09\d{9}$/'],
            'address' => 'required',
            'purpose' => 'required',
            'person_to_visit' => 'required',
            'department' => 'required',
        ]);
        $visit = Visit::with('visitor')->findOrFail($id);

        if ($visit->status === 'checked_in') {

            $alreadyInside = Visit::whereHas('visitor', function ($q) use ($request) {
                $q->where('full_name', $request->full_name)
                    ->where('contact_number', $request->contact_number);
            })
                ->where('status', 'checked_in')
                ->where('id', '!=', $visit->id)
                ->exists();

            if ($alreadyInside) {
                return back()->with('error', 'Visitor is already checked in and not yet checked out.');
            }
        }

        $visit->visitor->update([
            'full_name' => $request->full_name,
            'contact_number' => $request->contact_number,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        $visit->update([
            'purpose' => $request->purpose,
            'person_to_visit' => $request->person_to_visit,
            'department' => $request->department,
        ]);


        return redirect()->route('visits.index')->with('success', 'Visit updated successfully');
    }

    public function destroy($id)
    {
        Visit::findOrFail($id)->delete();

        return back()->with('success', 'Visit deleted');
    }

    public function checkout($id)
    {
        $visit = Visit::findOrFail($id);

        $visit->time_out = now();
        $visit->status = 'checked_out';
        $visit->duration = now()->diffInMinutes($visit->time_in);

        $visit->save();

        return back()->with('success', 'Checked out successfully');
    }

    public function exportPdf(Request $request)
    {
        $query = Visit::with('visitor');

        $query = $this->applyFilters($query, $request);

        $visits = $query->latest()->get();

        $filter = $request->filter_type ?? 'All';
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $pdf = Pdf::loadView('reports.visits_pdf', compact('visits', 'filter', 'startDate', 'endDate'));

        return $pdf->download('visit-report.pdf');
    }

    public function print(Request $request)
    {
        $query = Visit::with('visitor');

        $query = $this->applyFilters($query, $request);

        $visits = $query->latest()->get();

        $filter = $request->filter_type ?? 'All';
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        return view('reports.print', compact('visits', 'filter', 'startDate', 'endDate'));
    }
}
