@props(['light' => false])
<span @class(['kick', 'kick--lt' => $light])>{{ $slot }}</span>
