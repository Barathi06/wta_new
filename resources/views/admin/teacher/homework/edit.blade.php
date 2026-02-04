@extends('layouts.admin')

@section('content')
<style>
    /* பழைய ஸ்டைல்கள் */
    .material-item { padding: 5px 0; }
    .material-thumb { width: 40px; height: 40px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; transition: transform 0.2s ease-in-out; }
    .material-thumb:hover { transform: scale(1.1); cursor: pointer; }
    .material-thumb-placeholder { width: 40px; height: 40px; background-color: #f0f0f0; border-radius: 4px; border: 1px solid #ddd; }
    #materials-filter-container .form-select { max-width: 250px; }

    /* --- START: NEW PROFESSIONAL UI STYLES (HOMEWORK) --- */
    #materials-list-container, #book-search-results {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 15px;
    }

    .material-card {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        padding: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        position: relative;
    }

    .material-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        border-color: #999;
    }

    .material-card.selected {
        border-color: #007bff;
        background-color: #f0f8ff;
        box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);
    }

    .material-card-thumb {
        width: 75%;
        height: fit-content;
        object-fit: cover;
        border-radius: 6px;
        margin-bottom: 10px;
    }

    .material-card-title {
        font-size: 14px;
        font-weight: 500;
        color: #333;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        min-height: 40px;
    }

    .material-card .material-checkbox {
        display: none; /* Hide the checkbox */
    }

    .material-card.selected::after {
        content: '\f058';
        font-family: "Font Awesome 5 Solid";
        font-weight: 900;
        position: absolute;
        top: 10px;
        right: 10px;
        color: #007bff;
        font-size: 20px;
        background-color: white;
        border-radius: 50%;
    }
    /* --- END: NEW PROFESSIONAL UI STYLES (HOMEWORK) --- */
</style>

<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Edit Homework</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('homeworks.index') }}">View Homework</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">Edit Homework</li>
        </ul>
    </div>

    <div class="page-category">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Assign Homework for: {{ $homework->student->student_name ?? 'N/A' }}</h4>
                        <a href="{{ route('homeworks.index') }}" class="btn btn-secondary btn-sm ms-auto"><i class="fas fa-arrow-left"></i> Back to List</a>
                    </div>
                </div>

                <form action="{{ route('homeworks.update', $homework->id) }}" method="POST" id="editHomeworkForm">
                    @csrf
                    @method('PUT')

                    <div class="card-body">
                        <div id="selected-materials-storage"></div>
                        <div id="validation-error" class="alert alert-danger d-none mt-3"></div>

                       
                       

                        <h4 class="mb-3">Assigned Syllabus Materials</h4>
                        <div class="list-group">
                            @if($timetable)
                                @if($timetable->stage->isNotEmpty())
                                    @foreach($timetable->stage as $syl)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><strong>Stage:</strong> {{ $syl->stage_name }} - {{ $syl->syllabus_name }}</h6>
                                            <small class="text-muted">Category: Stage Content</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm view-materials-btn" data-type="stage" data-id="{{ $syl->id }}" data-title="Stage: {{ $syl->stage_name }} - {{ $syl->syllabus_name }}">
                                            <i class="fas fa-tasks"></i> View/Select Materials
                                        </button>
                                    </div>
                                    @endforeach
                                @endif

                                @if($timetable->samacheer->isNotEmpty())
                                    @foreach($timetable->samacheer as $syl)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><strong>Samacheer:</strong> {{ $syl->class_name }} - {{ $syl->subject_name }} - {{ $syl->syllabus_name }}</h6>
                                            <small class="text-muted">Category: Samacheer Material</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm view-materials-btn" data-type="samacheer" data-id="{{ $syl->id }}" data-title="Samacheer: {{ $syl->class_name }} - {{ $syl->subject_name }}">
                                            <i class="fas fa-tasks"></i> View/Select Materials
                                        </button>
                                    </div>
                                    @endforeach
                                 @endif

                                @if($timetable->sobl->isNotEmpty())
                                    @foreach($timetable->sobl as $syl)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><strong>SOBL:</strong> {{ $syl->stage_name }} - {{ $syl->syllabus_name }}</h6>
                                            <small class="text-muted">Category: SOBL Material</small>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm view-materials-btn" data-type="sobl" data-id="{{ $syl->id }}" data-title="SOBL: {{ $syl->stage_name }} - {{ $syl->syllabus_name }}">
                                            <i class="fas fa-tasks"></i> View/Select Materials
                                        </button>
                                    </div>
                                    @endforeach
                                @endif

                                @if($timetable->book->isNotEmpty())
                                    @foreach($timetable->book as $syl)
                                     <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0"><strong>Library Book:</strong> {{ $syl->book_name }}</h6>
                                            <small class="text-muted">Type: {{ $syl->type }}</small>
                                        </div>
                                        <div>
                                            @php $compositeId = "book-{$syl->id}"; @endphp
                                            
                                        </div>
                                    </div>
                                    @endforeach
                                @endif
                            @else
                                <div class="alert alert-warning text-center">No syllabus assigned to this student's timetable.</div>
                            @endif
                        </div>
                        <hr>

                        <h4 class="mb-3">Other Library Books</h4>
                        <button type="button" class="btn btn-success" id="open-book-search-modal-btn">
                            <i class="fas fa-search"></i> Search & Assign Books
                        </button>

                        <hr>
                         <div class="form-group">
                            <label for="custom_instructions">Other Homework</label>
                            <textarea class="form-control" id="custom_instructions" name="custom_instructions" rows="4" placeholder="Typing-based homework here...">{{ old('custom_instructions', $homework->custom_instructions) }}</textarea>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <a href="{{ route('homeworks.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" id="saveHomeworkBtn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- MODALS --}}
<div class="modal fade" id="materialsModal" tabindex="-1" aria-labelledby="materialsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="materialsModalLabel">Select Materials</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="materials-filter-container" class="d-flex flex-wrap gap-2 mb-3 border-bottom pb-3"></div>
                <div id="materials-list-container" style="max-height: 60vh; overflow-y: auto;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Next</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="bookSearchModal" tabindex="-1" aria-labelledby="bookSearchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookSearchModalLabel">Search & Assign Library Books</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group mb-3">
                    <input type="text" id="book-search-input" class="form-control" placeholder="Search for books by title or author...">
                    <button class="btn btn-outline-secondary" type="button" id="search-books-btn">Search</button>
                </div>
                <div id="book-search-results" class="border rounded p-2" style="min-height: 400px;"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Next</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    const ASSET_BASE_URL = "{{ url('/') }}";
    const materialsModal = new bootstrap.Modal(document.getElementById('materialsModal'));
    const bookSearchModal = new bootstrap.Modal(document.getElementById('bookSearchModal'));
    let selectedMaterials = new Set(@json($selectedMaterials ?? []));

    function syncSelectedToForm() {
        $('#selected-materials-storage').empty();
        selectedMaterials.forEach(id => {
            $('#selected-materials-storage').append(`<input type="hidden" name="materials[]" value="${id}">`);
        });
    }
    syncSelectedToForm();

    // --- START: MODIFIED EVENT LISTENERS ---
     $(document).on('click', '.material-card a', function(event) {
        event.stopPropagation();
    });
    // முழு கார்டையும் கிளிக் செய்வதைக் கையாள
    $(document).on('click', '.material-card', function() {
        const card = $(this);
        const checkbox = card.find('.material-checkbox');
        checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
    });

    // செక్‌பாக்ஸ் மாற்றங்களைக் கவனித்து UI-ஐப் புதுப்பிக்க
    $(document).on('change', '.material-checkbox', function() {
        const checkbox = $(this);
        const compositeId = checkbox.val();
        const card = checkbox.closest('.material-card');

        if (checkbox.prop('checked')) {
            selectedMaterials.add(compositeId);
            card.addClass('selected');
        } else {
            selectedMaterials.delete(compositeId);
            card.removeClass('selected');
        }
        syncSelectedToForm();
    });
    // --- END: MODIFIED EVENT LISTENERS ---

    // Syllabus Materials Modal (பழைய லாஜிக் அப்படியே)
    $('.view-materials-btn').on('click', function() {
        const type = $(this).data('type');
        const syllabusId = $(this).data('id');
        const title = $(this).data('title');
        const url = "{{ route('homeworks.getMaterialsForSyllabus', [':type', ':id']) }}".replace(':type', type).replace(':id', syllabusId);
        // ... மீதமுள்ள AJAX குறியீடு ...
        const filterContainer = $('#materials-filter-container');
        const listContainer = $('#materials-list-container');
        $('#materialsModalLabel').text(title);
        filterContainer.empty();
        listContainer.html('<div class="text-center p-5"><div class="spinner-border" role="status"></div></div>');
        materialsModal.show();
        $.ajax({
            url: url, type: 'GET',
            success: function(response) {
                // ... மீதமுள்ள AJAX success குறியீடு ...
                listContainer.empty();
                if (!response.materials || response.materials.length === 0) { listContainer.html('<p class="text-muted text-center p-3">No materials found.</p>'); return; }
                let filterHtml = '';
                if (type !== 'stage' && response.filters.types && response.filters.types.length > 0) { let typeOptions = response.filters.types.map(t => `<option value="${t}">${t}</option>`).join(''); filterHtml += `<select class="form-select" id="modal-type-filter"><option value="all">All Types</option>${typeOptions}</select>`; }
                if (response.filters.categories && response.filters.categories.length > 0) { let categoryOptions = response.filters.categories.map(c => `<option value="${c}">${c}</option>`).join(''); filterHtml += `<select class="form-select" id="modal-category-filter"><option value="all">All Categories</option>${categoryOptions}</select>`; }
                filterContainer.html(filterHtml);
                let contentHtml = response.materials.map(mat => buildMaterialHtml(mat, type)).join('');
                listContainer.html(contentHtml);
            },
            error: () => listContainer.html('<div class="alert alert-danger">Could not load materials.</div>')
        });
    });

    // Live Filtering Logic (பழைய லாஜிக் அப்படியே)
    $(document).on('change', '#modal-category-filter, #modal-type-filter', function() {
        const selectedCategory = $('#modal-category-filter').val() || 'all';
        const selectedType = $('#modal-type-filter').val() || 'all';
        $('#materials-list-container .material-card').each(function() {
            const itemCategory = $(this).data('category') || '';
            const itemType = $(this).data('type') || '';
            const categoryMatch = selectedCategory === 'all' || itemCategory == selectedCategory;
            const typeMatch = selectedType === 'all' || itemType == selectedType;
            $(this).toggle(categoryMatch && typeMatch);
        });
    });
    
    // Book Search (பழைய லாஜிக் அப்படியே)
    $('#open-book-search-modal-btn').on('click', () => { bookSearchModal.show(); fetchBooks("{{ route('homeworks.searchBooks') }}"); });
    $('#search-books-btn').on('click', () => { fetchBooks("{{ route('homeworks.searchBooks') }}?query=" + encodeURIComponent($('#book-search-input').val())); });
    $(document).on('click', '#book-search-results .pagination a', function(e) { e.preventDefault(); fetchBooks($(this).attr('href')); });
    function fetchBooks(url) {
        // ... மீதமுள்ள fetchBooks குறியீடு ...
        const resultsContainer = $('#book-search-results');
        resultsContainer.html('<div class="text-center p-5"><div class="spinner-border"></div></div>');
        $.ajax({
            url: url,
            success: function(response) {
                if (!response.data || response.data.length === 0) { resultsContainer.html('<p class="text-muted text-center p-3">No books found.</p>'); return; }
                let booksHtml = response.data.map(book => buildMaterialHtml(book, 'book')).join('');
                if (response.links) { booksHtml += `<nav><ul class="pagination pagination-sm justify-content-center mt-3">${response.links.map(link => `<li class="page-item ${link.active ? 'active' : ''} ${!link.url ? 'disabled' : ''}"><a class="page-link" href="${link.url}">${link.label}</a></li>`).join('')}</ul></nav>`; }
                resultsContainer.html(booksHtml);
            },
            error: () => resultsContainer.html('<p class="text-danger text-center p-3">Error searching books.</p>')
        });
    }

    // --- START: FULLY REWRITTEN buildMaterialHtml FUNCTION ---
    function buildMaterialHtml(mat, type) {
        const compositeId = `${type}-${mat.id}`;
        const isChecked = selectedMaterials.has(compositeId);
        const uniqueCheckboxId = `mat_${compositeId}`;
        const materialName = mat.heading_ta || mat.book_name || 'Unnamed Material';
        const selectedClass = isChecked ? 'selected' : '';
        
        // Data attributes for filtering
        const dataAttrs = `data-category="${mat.category || ''}" data-type="${mat.type || ''}"`;
        
        const thumbUrl = mat.thumb_image 
            ? `${ASSET_BASE_URL}/${mat.thumb_image}`
            : '';

        return `
        <div class="material-card ${selectedClass}" ${dataAttrs}>
            <input class="material-checkbox" type="checkbox" value="${compositeId}" id="${uniqueCheckboxId}" ${isChecked ? 'checked' : ''}>
            <a href="${ASSET_BASE_URL}/${mat.pdf}" target="_blank" onclick="event.stopPropagation()">
                <img src="${thumbUrl}" class="material-card-thumb" alt="${materialName}">
            </a>
            <div class="material-card-title">${materialName}</div>
        </div>`;
    }
    // --- END: REWRITTEN FUNCTION ---

    // Form Validation (பழைய லாஜிக் அப்படியே)
    $('#editHomeworkForm').on('submit', function(e) {
        if (selectedMaterials.size === 0 && $('#custom_instructions').val().trim() === '') {
            e.preventDefault();
            $('#validation-error').text('Please select at least one material OR provide custom instructions.').removeClass('d-none');
            $('html, body').animate({ scrollTop: 0 });
        } else {
            $('#validation-error').addClass('d-none');
            $('#saveHomeworkBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Saving...');
        }
    });
});
</script>
@endpush