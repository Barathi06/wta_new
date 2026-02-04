<?php

namespace App\Http\Controllers\Admin\UploadMaterials;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\SiteMenu\Librarytype;
use App\Models\Admin\UploadMaterials\Book;
use App\Models\Admin\SiteMenu\BookCategory;

class BookController extends Controller
{

    public function index(Request $request)
    {
        $perPage = session('books_entries', 10);
        $selectedBookType = session('books_type', '');
        $selectedBookCategory = session('books_category', '');
        $currentPage = $request->input('page', session('books_current_page', 1));

        $uniqueType = Librarytype::where('status', 'approved')
            ->distinct()
            ->pluck('type');

        $uniqueCategory = BookCategory::where('status', 'approved')
            ->distinct()
            ->pluck('category');


        $query = Book::orderBy('order', 'asc');
        if (!empty($selectedBookType)) {
            $query->where('type', $selectedBookType);
        }

        if (!empty($selectedBookCategory)) {
            $query->where('category', $selectedBookCategory);
        }

        $uploadBooks = $query->paginate($perPage);

        // If the current page is empty after a change, redirect to the last available page
        if ($uploadBooks->isEmpty() && $currentPage > 1) {
            $lastPage = $uploadBooks->lastPage();
            return redirect()->route('books.index', ['page' => $lastPage]);
        }

        // Store the current page in the session
        session(['books_current_page' => $uploadBooks->currentPage()]);

        return view('admin.teacher.upload-materials.books.index', compact('uploadBooks', 'perPage', 'uniqueType', 'uniqueCategory', 'selectedBookType', 'selectedBookCategory'));
    }

    public function filter(Request $request)
    {
        session([
            'books_entries' => $request->entries,
            'books_type' => $request->type,
            'books_category' => $request->category,
        ]);

        return response()->json(['success' => true]);
    }

    public function create()
    {
        $uniqueType = Librarytype::where('status', 'approved')
            ->distinct()
            ->pluck('type');

        $uniqueCategory = BookCategory::where('status', 'approved')
            ->distinct()
            ->pluck('category');

        return view('admin.teacher.upload-materials.books.create', compact('uniqueType', 'uniqueCategory'));
    }

    public function store(Request $request)
    {

        $rules = [
            'type' => 'required|string|max:255',
            'book_name' => 'required|string|max:500',
            'eng_book_name' => 'required|string|max:500',
            'thumb_image' => 'required|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048', // 2MB
            'sample_pdf' => 'required|mimes:pdf|max:5120', // 5MB
            'pdf' => 'required|mimes:pdf|max:10240', // 10MB
            'publication_name' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'short_desc' => 'required|string',
            'category' => 'required|string|max:255',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,disapproved',
            'audio_ppt_option' => 'required|in:yes,no',
        ];

        // Add conditional rule for audio_ppt if selected
        if ($request->input('audio_ppt_option') === 'yes') {
            $rules['audio_ppt'] = 'required|mimes:mp3,wav,ppt,pptx|max:61440'; // 60MB
        }

        // Perform all validation at once
        $validatedData = $request->validate($rules);


        // Handle thumb image upload
        if ($request->hasFile('thumb_image')) {
            $thumbImage = $request->file('thumb_image');
            $thumbImageName = time() . '_thumb.' . $thumbImage->getClientOriginalExtension();
            $thumbImage->move(public_path('books/thumb_image'), $thumbImageName);
            $validatedData['thumb_image'] = 'books/thumb_image/' . $thumbImageName;
        }

        // Handle sample PDF upload
        if ($request->hasFile('sample_pdf')) {
            $samplePdf = $request->file('sample_pdf');
            $samplePdfName = time() . '_sample.' . $samplePdf->getClientOriginalExtension();
            $samplePdf->move(public_path('books/sample_pdf'), $samplePdfName);
            $validatedData['sample_pdf'] = 'books/sample_pdf/' . $samplePdfName;
        }

        // Handle full PDF upload
        if ($request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->getClientOriginalExtension();
            $pdf->move(public_path('books/pdf'), $pdfName);
            $validatedData['pdf'] = 'books/pdf/' . $pdfName;
        }

        // Save audio_ppt_option
        $validatedData['audio_ppt_option'] = $request->audio_ppt_option;

        // Handle audio PPT file upload (only if option is yes)
        if ($request->audio_ppt_option == 'yes' && $request->hasFile('audio_ppt')) {
            $audioPptFile = $request->file('audio_ppt');
            $audioPptFileName = time() . '_audio_ppt.' . $audioPptFile->getClientOriginalExtension();
            $audioPptFile->move(public_path('books/audio_ppt'), $audioPptFileName);
            $validatedData['audio_ppt'] = 'books/audio_ppt/' . $audioPptFileName;
        } else {
            $validatedData['audio_ppt'] = null;
        }

        // Store into DB
        Book::create($validatedData);

        return redirect()->route('books.index')->with('success', 'Book Uploaded Successfully!');
    }

    public function edit(Book $Book)
    {
        $uniqueType = Librarytype::where('status', 'approved')
            ->distinct()
            ->pluck('type');

        $uniqueCategory = BookCategory::where('status', 'approved')
            ->distinct()
            ->pluck('category');
        return view('admin.teacher.upload-materials.books.edit', compact('Book', 'uniqueType', 'uniqueCategory'));
    }

    public function update(Request $request, Book $book)
    {

        $rules = [
            'type' => 'required|string|max:255',
            'book_name' => 'required|string|max:500',
            'eng_book_name' => 'required|string|max:500',
            'thumb_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|dimensions:width=200,height=200|max:2048', // 2MB
            'sample_pdf' => 'nullable|mimes:pdf|max:5120', // 5MB
            'pdf' => 'nullable|mimes:pdf|max:10240', // 10MB
            'publication_name' => 'required|string|max:255',
            'author_name' => 'required|string|max:255',
            'short_desc' => 'required|string',
            'category' => 'required|string|max:255',
            'uploaded_by' => 'required|string|max:255',
            'status' => 'required|string|in:pending,approved,disapproved,updated_pending',
            'audio_ppt_option' => 'required|in:yes,no',
        ];

        // Add conditional rule for audio_ppt if selected
        if ($request->input('audio_ppt_option') === 'yes') {
            $rules['audio_ppt'] = 'nullable|mimes:mp3,wav,ppt,pptx|max:61440'; // 60MB
            if (empty($book->audio_ppt)) {
                $rules['audio_ppt'] = 'required';
            }
        }

        // Perform all validation at once
        $validatedData = $request->validate($rules);


        // Upload and replace files if uploaded
        if ($request->hasFile('thumb_image')) {
            $image = $request->file('thumb_image');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('books/thumb_image'), $imageName);

            if ($book->thumb_image && file_exists(public_path($book->thumb_image))) {
                unlink(public_path($book->thumb_image));
            }

            $book->thumb_image = 'books/thumb_image/' . $imageName;
        }

        if ($request->hasFile('sample_pdf')) {
            $spdf = $request->file('sample_pdf');
            $samplePdfName = time() . '_sample.' . $spdf->extension();
            $spdf->move(public_path('books/sample_pdf'), $samplePdfName);

            if ($book->sample_pdf && file_exists(public_path($book->sample_pdf))) {
                unlink(public_path($book->sample_pdf));
            }

            $book->sample_pdf = 'books/sample_pdf/' . $samplePdfName;
        }

        if ($request->hasFile('pdf')) {
            $pdf = $request->file('pdf');
            $pdfName = time() . '_full.' . $pdf->extension();
            $pdf->move(public_path('books/pdf'), $pdfName);

            if ($book->pdf && file_exists(public_path($book->pdf))) {
                unlink(public_path($book->pdf));
            }

            $book->pdf = 'books/pdf/' . $pdfName;
        }

        // Handle audio_ppt upload only if option is 'yes'
        if ($request->audio_ppt_option === 'yes' && $request->hasFile('audio_ppt')) {
            $audio = $request->file('audio_ppt');
            $audioName = time() . '_audio.' . $audio->extension();
            $audio->move(public_path('books/audio_ppt'), $audioName);

            if ($book->audio_ppt && file_exists(public_path($book->audio_ppt))) {
                unlink(public_path($book->audio_ppt));
            }

            $book->audio_ppt = 'books/audio_ppt/' . $audioName;
        }


        // If option changed to 'no', remove old file
        if ($request->audio_ppt_option === 'no' && $book->audio_ppt) {
            if (file_exists(public_path($book->audio_ppt))) {
                unlink(public_path($book->audio_ppt));
            }
            $book->audio_ppt = null;
        }

        // Update all other fields
        $book->type = $request->type;
        $book->book_name = $request->book_name;
        $book->eng_book_name = $request->eng_book_name;
        $book->publication_name = $request->publication_name;
        $book->author_name = $request->author_name;
        $book->short_desc = $request->short_desc;
        $book->category = $request->category;
        $book->uploaded_by = $request->uploaded_by;
        $book->status = $request->status;
        $book->audio_ppt_option = $request->audio_ppt_option;
        $book->save();

        // Store session values
        session([
            'books_current_page' => $request->input('page', session('books_current_page', 1)),
            'books_updated_record_id' => $book->id
        ]);

        return redirect()->route('books.index', ['page' => session('books_current_page')])
            ->with('success', 'Book Updated Successfully!');
    }

    public function approve(Request $request)
    {
        $activeTab = $request->query('tab', session('books_approve_active_tab', 'pending'));
        session(['books_approve_active_tab' => $activeTab]);

        // --- Read all filters directly from the session ---
        $perPage = session('books_approve_entries', 10);
        $selectedCategory = session('books_approve_category', '');
        $selectedBookName = session('books_approve_book_name', '');
        $selectedPublication = session('books_approve_publication', '');

        $query = Book::orderBy('order', 'asc');

        if (!empty($selectedCategory)) {
            $query->where('category', $selectedCategory);
        }
        if (!empty($selectedBookName)) {
            $query->where('book_name', $selectedBookName);
        }
        if (!empty($selectedPublication)) {
            $query->where('publication_name', $selectedPublication);
        }

        $uniqueCategories = Book::select('category')->distinct()->pluck('category');
        $uniqueBookNames = Book::select('book_name')->distinct()->pluck('book_name');
        $uniquePublications = Book::select('publication_name')->distinct()->pluck('publication_name');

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

        return view('admin.hod.upload-materials.books.approve', compact(
            'pendingPages',
            'approvedPages',
            'disapprovedPages',
            'deleteRequestedPages',
            'perPage',
            'uniqueCategories',
            'uniqueBookNames',
            'uniquePublications',
            'selectedCategory',
            'selectedBookName',
            'selectedPublication',
            'counts',
            'activeTab'
        ));
    }

    /**
     * Apply and save book filters to the session via an AJAX POST request.
     */
    public function applyFilters(Request $request)
    {
        session([
            'books_approve_entries' => $request->input('entries', 10),
            'books_approve_category' => $request->input('category', ''),
            'books_approve_book_name' => $request->input('book_name', ''),
            'books_approve_publication' => $request->input('publication', ''),
        ]);

        return response()->json(['success' => 'Book filters applied successfully.']);
    }

    /**
     * Reset all book filters from the session.
     */
    public function resetFilters()
    {
        session()->forget([
            'books_approve_active_tab',
            'books_approve_entries',
            'books_approve_category',
            'books_approve_book_name',
            'books_approve_publication'
        ]);
        return redirect()->route('uploadBooks.approve');
    }

    // --- மற்ற செயல்பாடுகளில் எந்த மாற்றமும் இல்லை ---

    public function updateStatus(Request $request, Book $book)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'reason' => 'nullable|required_if:status,disapproved|string|max:1000',
        ]);

        $book->status = $request->status;
        $book->reason = ($request->status == 'disapproved') ? $request->reason : null;
        if ($book->status == 'approved') {
            $book->delete_reason = null;
        }
        $book->save();

        $message = match ($request->status) {
            'approved' => 'Book has been approved!',
            'disapproved' => 'Book has been disapproved!',
            'pending' => 'Book marked as pending!',
        };

        return response()->json(['success' => $message]);
    }

    public function bulkUpdateStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => 'required|array',
            'ids.*' => 'integer|exists:books,id',
            'status' => 'required|string|in:approved,disapproved,pending',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $ids = $request->input('ids');
        $status = $request->input('status');

        Book::whereIn('id', $ids)->update([
            'status' => $status,
            'reason' => ($status == 'disapproved') ? 'Bulk action disapproval.' : null
        ]);

        return response()->json(['success' => count($ids) . ' books have been updated successfully.']);
    }

    public function show(Book $book)
    {
        return response()->json($book);
    }

    public function requestDelete(Request $request, Book $book)
    {

        $request->validate(['reason' => 'required|string|max:1000']);

        $book->status = 'delete_requested';
        $book->delete_reason = $request->reason;
        $book->save();

        return response()->json(['success' => 'Delete request for the book has been submitted.']);
    }

    public function destroy(Book $book)
    {
        $book->delete();

        $message = 'Book Deleted!';

        return response()->json([
            'success' => $message,
            'status' => 'delete'
        ]);
    }

    public function reorder(Request $request)
    {
        $query = Book::where('status', 'approved')->orderBy('order', 'asc');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $books = $query->get();

        $uniqueType = Librarytype::where('status', 'approved')->distinct()->pluck('type');
        $uniqueCategory = BookCategory::where('status', 'approved')->distinct()->pluck('category');

        return view('admin.teacher.upload-materials.books.reorder', compact('books', 'uniqueType', 'uniqueCategory'));
    }

    public function saveOrder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
        ]);

        foreach ($request->order as $item) {
            Book::where('id', $item['id'])->update(['order' => $item['position']]);
        }

        return response()->json(['success' => true]);
    }
}
