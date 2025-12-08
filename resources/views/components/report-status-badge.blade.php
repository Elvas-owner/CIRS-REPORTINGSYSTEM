@props(['status', 'id'])

@php
    $classes = [
        'pending'     => 'status-badge status-pending',
        'in_progress' => 'status-badge status-progress',
        'resolved'    => 'status-badge status-resolved',
    ];

    $label = $status === 'in_progress' ? 'In Progress' : ucfirst($status);
@endphp

<span id="status-badge-{{ $id }}"
      class="status-badge 
      {{ $status == 'pending' ? 'status-pending' :
        ($status == 'in_progress' ? 'status-progress' : 'status-resolved') }}">
    {{ ucwords(str_replace('_',' ', $status)) }}
</span>

