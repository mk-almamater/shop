@php
    $colors = ['in_progress' => 'warning', 'completed' => 'info', 'picked_up' => 'success'];
    $icons = ['in_progress' => 'bi-tools', 'completed' => 'bi-hourglass-split', 'picked_up' => 'bi-bag-check'];
    $status = $computer->status();
@endphp
<span class="badge text-bg-{{ $colors[$status] }}">
    <i class="bi {{ $icons[$status] }}"></i> {{ $computer->statusLabel() }}
</span>
