<?php

namespace App\Http\Controllers\Admin\SiteMenu;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\SiteMenu\Event;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $perPage = session('event_entries', 10);
        $selectedHeading = session('event_heading', '');
        $status = session('event_status', 'all');
        $currentPage = $request->input('page', session('event_current_page', 1));

        $uniqueheading = Event::select('heading')
            ->distinct()
            ->orderBy('order', 'asc')
            ->pluck('heading');


        $query = Event::orderBy('order', 'asc');

        if (!empty($selectedHeading)) {
            $query->where('heading', $selectedHeading);
        }

        if ($status && $status !== 'all') {
            $query->where('status', $status);
        }

        $events = $query->paginate($perPage);

        if ($events->isEmpty() && $currentPage > 1) {
            $lastPage = $events->lastPage();
            return redirect()->route('events.index', ['page' => $lastPage]);
        }

        session(['event_current_page' => $events->currentPage()]);

        $countQuery = Event::query();
        if (!empty($selectedHeading)) {
            $countQuery->where('heading', $selectedHeading);
        }

        $counts = [
            'all' => (clone $countQuery)->count(),
            'pending' => (clone $countQuery)->where('status', 'pending')->count(),
            'approved' => (clone $countQuery)->where('status', 'approved')->count(),
            'disapproved' => (clone $countQuery)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $countQuery)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.curriculum_admin.site_menus.events.index', compact('events', 'perPage', 'uniqueheading', 'selectedHeading', 'counts'));
    }

    public function filter(Request $request)
    {
        session([
            'event_entries' => $request->entries,
            'event_heading' => $request->heading,
            'event_status' => $request->status,
        ]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request)
    {
        $selectedHeading = $request->get('heading');

        $query = Event::where('status', 'approved')->orderBy('order', 'asc');

        if (!empty($selectedHeading)) {
            $query->where('heading', $selectedHeading);
        }

        $events = $query->get();

        if ($request->ajax()) {
            return response()->json($events);
        }

        $uniqueHeadings = Event::where('status', 'approved')
            ->select('heading')
            ->distinct()
            ->pluck('heading');

        return view('admin.curriculum_admin.site_menus.events.reorder', compact('events', 'uniqueHeadings', 'selectedHeading'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Event::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }

    public function requestDelete(Request $request, Event $event)
    {
        $request->validate(['reason' => 'required|string|max:1000']);

        $event->status = 'delete_requested';
        $event->delete_reason = $request->reason;
        $event->save();

        return response()->json(['success' => 'Delete request submitted successfully.']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.curriculum_admin.site_menus.events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request);

        $request->validate([
            'date' => 'required|date_format:d-m-Y',
            'time' => 'required|string',
            'place' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'participants' => 'required|string',
            'image' => 'required|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo1' => 'required|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo2' => 'required|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo3' => 'required|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo4' => 'required|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
        ]);

        $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

        $imagePath = time() . uniqid() . "." . $request->image->extension();
        $request->image->move(public_path('events'), $imagePath);

        $photo1Path = time() . uniqid() . "." . $request->photo1->extension();
        $request->photo1->move(public_path('events'), $photo1Path);

        $photo2Path = time() . uniqid() . "." . $request->photo2->extension();
        $request->photo2->move(public_path('events'), $photo2Path);

        $photo3Path = time() . uniqid() . "." . $request->photo3->extension();
        $request->photo3->move(public_path('events'), $photo3Path);

        $photo4Path = time() . uniqid() . "." . $request->photo4->extension();
        $request->photo4->move(public_path('events'), $photo4Path);

        Event::create([
            'date' => $date,
            'time' => $request->time,
            'place' => $request->place,
            'heading' => $request->heading,
            'description' => $request->description,
            'participants' => $request->participants,
            'image' => 'events/' . $imagePath,
            'photo1' => 'events/' . $photo1Path,
            'photo2' => 'events/' . $photo2Path,
            'photo3' => 'events/' . $photo3Path,
            'photo4' => 'events/' . $photo4Path,
            'status' => $request->status,

        ]);

        return redirect()->route('events.index')->with('success', 'Event Added Successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('admin.curriculum_admin.site_menus.events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'date' => 'required|date_format:d-m-Y',
            'time' => 'required|string',
            'place' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'participants' => 'required|string',
            'image' => 'nullable|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo1' => 'nullable|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo2' => 'nullable|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo3' => 'nullable|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
            'photo4' => 'nullable|image|mimes:webp,png,jpeg,jpg|max:10000|dimensions:width=400,height=300',
        ]);

        // Handle image upload only if provided
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . uniqid() . "." . $image->extension();
            $image->move(public_path('events'), $imageName);

            // Delete old image (if exists)
            if ($event->image) {
                $oldImagePath = public_path($event->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $event->image = 'events/' . $imageName;
        }

        // Handle image upload only if provided
        if ($request->hasFile('photo1')) {
            $photo1 = $request->file('photo1');
            $photo1Name = time() . uniqid() . "." . $photo1->extension();
            $photo1->move(public_path('events'), $photo1Name);

            // Delete old image (if exists)
            if ($event->photo1) {
                $oldImagePath = public_path($event->photo1);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $event->photo1 = 'events/' . $photo1Name;
        }

        // Handle image upload only if provided
        if ($request->hasFile('photo2')) {
            $photo2 = $request->file('photo2');
            $photo2Name = time() . uniqid() . "." . $photo2->extension();
            $photo2->move(public_path('events'), $photo2Name);

            // Delete old image (if exists)
            if ($event->photo2) {
                $oldImagePath = public_path($event->photo2);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $event->photo2 = 'events/' . $photo2Name;
        }

        // Handle image upload only if provided
        if ($request->hasFile('photo3')) {
            $photo3 = $request->file('photo3');
            $photo3Name = time() . uniqid() . "." . $photo3->extension();
            $photo3->move(public_path('events'), $photo3Name);

            // Delete old image (if exists)
            if ($event->photo3) {
                $oldImagePath = public_path($event->photo3);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $event->photo3 = 'events/' . $photo3Name;
        }

        // Handle image upload only if provided
        if ($request->hasFile('photo4')) {
            $photo4 = $request->file('photo4');
            $photo4Name = time() . uniqid() . "." . $photo4->extension();
            $photo4->move(public_path('events'), $photo4Name);

            // Delete old image (if exists)
            if ($event->photo4) {
                $oldImagePath = public_path($event->photo4);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $event->photo4 = 'events/' . $photo4Name;
        }

        $date = Carbon::createFromFormat('d-m-Y', $request->date)->format('Y-m-d');

        // Update fields
        $event->update([
            'date' => $date,
            'time' => $request->time,
            'place' => $request->place,
            'heading' => $request->heading,
            'description' => $request->description,
            'participants' => $request->participants,
            'image' => $event->image,
            'photo1' => $event->photo1,
            'photo2' => $event->photo2,
            'photo3' => $event->photo3,
            'photo4' => $event->photo4,
            'status' => $request->status,
        ]);

        // Store the updated record ID and current page in the session
        session([
            'event_current_page' => request()->input('page', session('event_current_page', 1)),
            'event_updated_record_id' => $event->id
        ]);

        return redirect()->route('events.index', ['page' => session('event_current_page')])
            ->with('success', 'Event Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('event_approve_active_tab', 'pending'));
        session(['event_approve_active_tab' => $activeTab]);

        $perPage = session('event_approve_entries', 10);
        $selectedHeading = session('event_approve_heading', '');

        $query = Event::orderBy('order', 'asc');

        if (!empty($selectedHeading)) {
            $query->where('heading', $selectedHeading);
        }

        $uniqueheading = Event::select('heading')->distinct()->pluck('heading');

        $pendingPages = (clone $query)->whereIn('status', ['pending', 'updated_pending'])->paginate($perPage, ['*'], 'pending_page')->withQueryString();
        $approvedPages = (clone $query)->where('status', 'approved')->paginate($perPage, ['*'], 'approved_page')->withQueryString();
        $disapprovedPages = (clone $query)->where('status', 'disapproved')->paginate($perPage, ['*'], 'disapproved_page')->withQueryString();
        $deleteRequestedPages = (clone $query)->where('status', 'delete_requested')->paginate($perPage, ['*'], 'delete_requested_page')->withQueryString();

        $counts = [
            'pending' => (clone $query)->whereIn('status', ['pending', 'updated_pending'])->count(),
            'approved' => (clone $query)->where('status', 'approved')->count(),
            'disapproved' => (clone $query)->where('status', 'disapproved')->count(),
            'delete_requested' => (clone $query)->where('status', 'delete_requested')->count(),
        ];

        return view('admin.site_admin.site_menus.events.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueheading',
            'selectedHeading',
            'counts',
            'activeTab'
        ));
    }

    public function applyFilters(Request $request)
    {
        session([
            'event_approve_entries' => $request->input('entries', 10),
            'event_approve_heading' => $request->input('heading', ''),
        ]);

        return response()->json(['success' => 'Filters applied successfully.']);
    }

    public function updateStatus(Request $request, Event $event)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $event->status = $request->status;
        $event->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($event->status == 'approved') {
            $event->delete_reason = null;
        }
        $event->save();

        $message = match ($request->status) {
            'approved' => 'Event has been approved!',
            'disapproved' => 'Event has been disapproved!',
            'pending' => 'Event marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:events,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        Event::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' items updated successfully.']);
    }

    public function show(Event $event)
    {
        return response()->json($event);
    }


    public function destroy(Event $event)
    {
        $event->delete();

        $message = 'Event Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }
}
