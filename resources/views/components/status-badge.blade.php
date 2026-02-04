<div>
    <!-- The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh -->

    @php
        $colors = [
            'pending' => 'warning',
            'paid' => 'success',
            'partially paid' => 'info',
            'approved' => 'success',
            'disapproved' => 'danger',
            'active' => 'success',
            'inactive' => 'danger',
            'activated' => 'success',
            'deactivated' => 'danger',
            'ontrial' => 'info',
            'delete_requested' => 'dark',
            'updated_pending' => 'primary', // Added based on your first screenshot
        ];
        $color = $colors[$status] ?? 'secondary';
    @endphp

    <span class="badge bg-{{ $color }}-subtle text-{{ $color }}-emphasis px-3 py-2 rounded-2 d-inline-block text-center fw-medium border-0"
        style="min-width: 120px;">
        {{ ucfirst($status) }}
    </span>

</div>