@php
    $class = 'grade-low';
    if ($grade >= 16) $class = 'grade-excellent';
    elseif ($grade >= 14) $class = 'grade-good';
    elseif ($grade >= 10) $class = 'grade-average';
@endphp
<span class="grade-badge {{ $class }}">{{ number_format($grade, 2) }}</span>
