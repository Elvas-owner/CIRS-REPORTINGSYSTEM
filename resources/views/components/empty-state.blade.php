@props(['message' => 'No data found', 'icon' => 'bi-inbox', 'colspan' => 1])

<tr>
    <td colspan="{{ $colspan }}" class="text-center py-5">
        <i class="bi {{ $icon }} fs-1 text-muted mb-3 d-block"></i>
        <p class="text-muted mb-0">{{ $message }}</p>
    </td>
</tr>