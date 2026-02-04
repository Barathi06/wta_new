@extends('layouts.admin')

@section('content')
<div class="page-inner">
    <div class="page-header">
        <h4 class="page-title">Grade Homework</h4>
        <ul class="breadcrumbs">
            <li class="nav-home"><a href="#"><i class="icon-home"></i></a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item"><a href="{{ route('homeworks.index') }}">View Homework</a></li>
            <li class="separator"><i class="icon-arrow-right"></i></li>
            <li class="nav-item">Grade Homework</li>
        </ul>
    </div>

    <div class="page-category">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h4 class="card-title">Grading Homework for: {{ $homework->student->student_name ?? 'N/A' }}</h4>
                    </div>
                </div>

                <form action="{{ route('homeworks.updateGrade', $homework->id) }}" method="POST" id="gradeHomeworkForm" class="needs-validation" novalidate>
                    @csrf
                    <div class="card-body">
                        {{-- Use Bootstrap's grid system for a two-column layout --}}
                        <div class="row">
                            {{-- LEFT COLUMN: FORM CONTROLS --}}
                            <div class="col-lg-5">
                                <h4>Grading Details</h4>
                                <hr>

                                {{-- Completion Status --}}
                                <div class="form-group">
                                    <label>Homework Status</label>
                                    {{-- CORRECTED LOGIC: Determine the default status based on the integer value from the DB --}}
                                    @php
                                        // Set default status. If is_completed is 0, it's 'not_completed'. Otherwise (if it's 1 or NULL), it's 'completed'.
                                        $currentStatus = ($homework->is_completed === 0) ? 'not_completed' : 'completed';
                                    @endphp
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="completion_status" id="status_completed" value="completed" 
                                               {{ old('completion_status', $currentStatus) == 'completed' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="status_completed">Completed</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="completion_status" id="status_not_completed" value="not_completed" 
                                               {{ old('completion_status', $currentStatus) == 'not_completed' ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="status_not_completed">Not Completed</label>
                                    </div>
                                </div>


                                {{-- Reason for Incomplete --}}
                                <div id="incomplete-reason-container" class="form-group" style="display: none;">
                                    <label for="reason_for_incomplete">Reason for being incomplete</label>
                                    <textarea name="reason_for_incomplete" id="reason_for_incomplete" class="form-control" rows="3">{{ old('reason_for_incomplete', $homework->reason_for_incomplete) }}</textarea>
                                    <div class="invalid-feedback">
                                        Please provide a reason for the incomplete status.
                                    </div>
                                </div>

                                {{-- Grading Container (for completed homework) --}}
                                <div id="grading-container" style="display: none;">
                                    {{-- Step 1: Upload and Notes --}}
                                    <h5>Step 1: Upload & Add Notes</h5>
                                    <div class="form-group">
                                        <label for="corrected_image_upload">Upload Student's Homework Image</label>
                                        <input type="file" id="corrected_image_upload" class="form-control" accept="image/*">
                                        <small class="form-text text-muted">Upload an image to view it on the right.</small>
                                    </div>
                                    <div class="form-group">
                                        <label for="notes">Extra Notes</label>
                                        <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Add any extra notes for the student or parents...">{{ old('notes', $homework->notes) }}</textarea>
                                    </div>
                                    <hr>

                                    {{-- Step 3: Rating and Performance --}}
                                    <h5>Step 3: Provide Rating & Performance</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="rating">Rating (1-5)</label>
                                                <select name="rating" id="rating" class="form-select">
                                                    <option value="">Select a rating</option>
                                                    @for ($i = 1; $i <= 5; $i++)
                                                    <option value="{{ $i }}" {{ old('rating', $homework->rating) == $i ? 'selected' : '' }}>{{ $i }} Star(s)</option>
                                                    @endfor
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select a rating.
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="performance">Performance</label>
                                                <select name="performance" id="performance" class="form-select">
                                                    <option value="">Select performance</option>
                                                    @foreach (['Excellent', 'Good', 'Average', 'Needs Improvement', 'Poor'] as $perf)
                                                    <option value="{{ $perf }}" {{ old('performance', $homework->performance) == $perf ? 'selected' : '' }}>{{ $perf }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="invalid-feedback">
                                                    Please select a performance level.
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- RIGHT COLUMN: IMAGE EDITOR --}}
                            <div class="col-lg-7">
                                <h4>Step 2: Homework Preview & Editor</h4>
                                <hr>
                                <div id="image-editor-container" class="text-center p-3 border rounded" style="min-height: 400px; background-color: #f8f9fa;">
                                    @if($homework->corrected_image)
                                    <img id="image-to-edit" src="{{ asset('storage/' . $homework->corrected_image) }}" style="max-width: 100%; max-height: 60vh;"/>
                                    @else
                                    <p class="text-muted pt-5">Please upload an image in Step 1 to begin editing.</p>
                                    @endif
                                </div>
                                <button type="button" id="edit-image-btn" class="btn btn-info mt-3" disabled><i class="fas fa-paint-brush"></i> Annotate Image</button>
                                <input type="hidden" name="corrected_image_base64" id="corrected_image_base64">
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-end">
                        <a href="{{ route('homeworks.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Grade</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Add marker.js library --}}
<script src="https://cdn.jsdelivr.net/npm/markerjs2/markerjs2.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form and input elements
    const gradeForm = document.getElementById('gradeHomeworkForm');
    const statusCompleted = document.getElementById('status_completed');
    const statusNotCompleted = document.getElementById('status_not_completed');
    const gradingContainer = document.getElementById('grading-container');
    const incompleteContainer = document.getElementById('incomplete-reason-container');
    const reasonTextarea = document.getElementById('reason_for_incomplete');
    const ratingSelect = document.getElementById('rating');
    const performanceSelect = document.getElementById('performance');
    
    // Image editor elements
    const editImageBtn = document.getElementById('edit-image-btn');
    const imageUploadInput = document.getElementById('corrected_image_upload');
    const hiddenBase64Input = document.getElementById('corrected_image_base64');
    const editorContainer = document.getElementById('image-editor-container');
    let imageToEdit = document.getElementById('image-to-edit'); // May not exist on page load

    // Function to control visibility of grading sections and set validation attributes
    function toggleGradingView() {
        if (statusCompleted.checked) {
            gradingContainer.style.display = 'block';
            incompleteContainer.style.display = 'none';
            reasonTextarea.required = false;
            ratingSelect.required = true;
            performanceSelect.required = true;
        } else {
            gradingContainer.style.display = 'none';
            incompleteContainer.style.display = 'block';
            reasonTextarea.required = true;
            ratingSelect.required = false;
            performanceSelect.required = false;
        }
    }

    // Event listeners for radio buttons
    statusCompleted.addEventListener('change', toggleGradingView);
    statusNotCompleted.addEventListener('change', toggleGradingView);
    
    // Initial check on page load to set the correct view
    toggleGradingView();

    // Enable 'Edit Image' button if an image already exists
    if (imageToEdit && imageToEdit.src) {
        editImageBtn.disabled = false;
    }

    // Handle new image upload
    imageUploadInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                editorContainer.innerHTML = '';
                const newImg = document.createElement('img');
                newImg.id = 'image-to-edit';
                newImg.src = e.target.result;
                newImg.style.maxWidth = '100%';
                newImg.style.maxHeight = '60vh';
                editorContainer.appendChild(newImg);
                imageToEdit = newImg;
                
                editImageBtn.disabled = false;
                hiddenBase64Input.value = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    });

    // Handle image editing with marker.js
    editImageBtn.addEventListener('click', function() {
        if (imageToEdit) {
            const markerArea = new markerjs2.MarkerArea(imageToEdit);
            markerArea.addEventListener('render', (event) => {
                imageToEdit.src = event.dataUrl;
                hiddenBase64Input.value = event.dataUrl; // Update hidden input with corrected image
            });
            markerArea.show();
        } else {
            alert('No image found to edit. Please upload one first.');
        }
    });

    // Bootstrap 5 form validation script
    gradeForm.addEventListener('submit', function(event) {
        if (!gradeForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        gradeForm.classList.add('was-validated');
    }, false);
});
</script>
@endpush