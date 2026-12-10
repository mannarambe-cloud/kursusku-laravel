@php
    $code = strtoupper((string) ($course->code ?? ''));
    $name = strtolower((string) ($course->name ?? ''));
    $iconFile = null;
    $fallbackEmoji = '📘';

    if (str_starts_with($code, 'WEB') || str_contains($name, 'web') || str_contains($name, 'html') || str_contains($name, 'css')) {
        $iconFile = 'web.webp'; $fallbackEmoji = '🌐';
    } elseif (str_starts_with($code, 'PHP') || str_contains($name, 'php')) {
        $iconFile = 'php.webp'; $fallbackEmoji = '💻';
    } elseif (str_starts_with($code, 'LAR') || str_starts_with($code, 'LRV') || str_contains($name, 'laravel')) {
        $iconFile = 'laravel.webp'; $fallbackEmoji = '🚀';
    } elseif (str_starts_with($code, 'UI') || str_contains($name, 'bootstrap') || str_contains($name, 'desain') || str_contains($name, 'ui ')) {
        $iconFile = 'ui.webp'; $fallbackEmoji = '🎨';
    } elseif (str_starts_with($code, 'AI') || str_contains($name, 'artificial intelligence')) {
        $fallbackEmoji = '🤖';
    } elseif (str_starts_with($code, 'NET') || str_contains($name, 'jaringan')) {
        $fallbackEmoji = '🌐';
    } elseif (str_starts_with($code, 'JS') || str_contains($name, 'javascript')) {
        $fallbackEmoji = '⚡';
    } elseif (str_starts_with($code, 'AJAX') || str_contains($name, 'ajax')) {
        $fallbackEmoji = '🔄';
    } elseif (str_starts_with($code, 'CYB') || str_contains($name, 'siber') || str_contains($name, 'keamanan')) {
        $fallbackEmoji = '🔐';
    } elseif (str_contains($name, 'database')) {
        $fallbackEmoji = '🗄️';
    }
@endphp
<span class="course-icon-wrap" title="Ikon {{ $course->name }}">
    @if($course->icon_image)
        <img class="course-icon-img" src="{{ asset('storage/'.$course->icon_image) }}" alt="Ikon {{ $course->name }}">
    @elseif($iconFile)
        <img class="course-icon-img" src="{{ asset('images/course-icons/'.$iconFile) }}" alt="Ikon {{ $course->name }}">
    @else
        <span class="course-icon-emoji" aria-hidden="true">{{ $fallbackEmoji }}</span>
    @endif
</span>
