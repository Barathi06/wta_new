@php
    $selected = $selected_option ?? '';
    $showFile = $selected == 'yes' ? '' : 'display: none;';
@endphp

<div class="mb-3 col-md-6">
    <label class="col-form-label fw-semibold">{{ $label }} <span class="text-danger">*</span></label><br>

    <div class="form-check form-check-inline">
        <input class="form-check-input @error($input_name) is-invalid @enderror" type="radio" name="{{ $input_name }}"
            id="{{ $input_name }}_yes" value="yes" {{ $selected == 'yes' ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="{{ $input_name }}_yes">Yes</label>
    </div>

    <div class="form-check form-check-inline">
        <input class="form-check-input @error($input_name) is-invalid @enderror" type="radio"
            name="{{ $input_name }}" id="{{ $input_name }}_no" value="no"
            {{ $selected == 'no' ? 'checked' : '' }}>
        <label class="form-check-label fw-semibold" for="{{ $input_name }}_no">No</label>
    </div>
    @error($input_name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3 col-md-6" id="{{ $input_name }}_div" style="{{ $showFile }}">
    <label class="col-form-label fw-semibold">{{ ucfirst(str_replace('_', ' ', $file_input_name)) }} கோப்பு <span
            class="text-danger">*</span></label>
    <input type="file" class="form-control @error($file_input_name) is-invalid @enderror"
        name="{{ $file_input_name }}" accept="{{ $file_accept }}">
    @error($file_input_name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <small class="form-text text-muted d-block mt-1">
        <strong>Note:</strong> {{ $file_note }}. <strong>Max Size:</strong> <span
            class="text-primary">{{ $file_size }}</span>.
    </small>
    
    @if (!empty($isEdit) && session('errors'))
        <small class="text-warning">If a file already exists, leave this field empty to retain it.</small>
    @endif

    @if (!empty($existing_file))
        <div class="mt-2">
            <a href="{{ asset($existing_file) }}"
                target="_blank">{{ $existing_file_label ?? 'View Existing File' }}</a>
        </div>
    @endif
</div>
