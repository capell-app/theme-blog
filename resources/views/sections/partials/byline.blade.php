{{-- Who wrote it, when, how long it takes and what it is about. Expects a Byline as $byline; $initials draws the author's. --}}
@if (! $byline->isEmpty())
    <p class="eser-byline">
        @if (($initials ?? false) && $byline->initials !== '')
            <span
                class="eser-portrait eser-initials"
                aria-hidden="true"
                >{{ $byline->initials }}</span
            >
        @endif
        @if ($byline->authorLine !== '')
            <span>{{ $byline->authorLine }}</span>
        @endif
        @if ($byline->date !== '')
            <time
                @if ($byline->datetime !== '') datetime="{{ $byline->datetime }}" @endif
                >{{ $byline->date }}</time
            >
        @endif
        @foreach ($byline->facts as $fact)
            <span>{{ $fact }}</span>
        @endforeach
        @if ($byline->topic !== '')
            @if (filled($byline->topicUrl))
                <a href="{{ $byline->topicUrl }}">{{ $byline->topic }}</a>
            @else
                <span>{{ $byline->topic }}</span>
            @endif
        @endif
    </p>
@endif
