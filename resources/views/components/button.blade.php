@props(['type', 'content'])

<button type="{{ $type }}">
    {{ $slot }}

    <p>{{$content}}</p>
</button>