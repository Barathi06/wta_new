{{-- form_top_note.blade.php --}}
{{-- @php echo session('errors'); @endphp --}}
@if (session('errors'))
    <div class="alert alert-warning p-2 mb-3">
        <strong>Note:</strong> {{ $message ?? 'Please re-upload any file inputs if validation fails.' }}
    </div>
@endif
