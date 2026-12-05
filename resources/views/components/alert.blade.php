@props([
    'type' => 'success',
    'message' => null,
])

@if ($message)
    <div style="
        padding: 12px 16px;
        margin: 15px 0;
        border-radius: 6px;
        background-color: {{ $type === 'success' ? '#d1fae5' : '#fee2e2' }};
        color: {{ $type === 'success' ? '#065f46' : '#991b1b' }};
        border: 1px solid {{ $type === 'success' ? '#6ee7b7' : '#fca5a5' }};
    ">
        {{ $message }}
    </div>
@endif
