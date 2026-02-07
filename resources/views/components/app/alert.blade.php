@props(["status" => "success"])

<div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 5000)"
    x-show="show"
    x-transition.opacity.duration.300ms
    class="fixed top-21 right-4 z-50 max-w-sm"
>
    <div {{ $attributes->merge(['class' => 'border-l-4 p-4 ' .
        ($status === 'success' ? 'bg-green-50 border-green-400 text-green-700' :
        ($status === 'error' ? 'bg-red-50 border-red-400 text-red-700' :
        'bg-blue-50 border-blue-400 text-blue-700'))]) }}>
        {{ $slot }}
    </div>
</div>
