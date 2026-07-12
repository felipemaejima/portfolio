@php
    use App\Modules\Auth\Enums\LanguageLevel;

    $location = collect([
        $profile->location['city'] ?? null,
        $profile->location['state'] ?? null,
        $profile->location['country'] ?? null,
    ])->filter()->implode(', ');

    $availability = collect($profile->availability)->map->label()->implode(' · ');
    $workModes = collect($profile->work_modes)->map->label()->implode(' · ');
@endphp
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #1f2937; font-size: 12px; line-height: 1.5; margin: 0; }
        h1 { font-size: 24px; margin: 0 0 2px; }
        h2 { font-size: 13px; text-transform: uppercase; letter-spacing: 1px;
             border-bottom: 1px solid #d1d5db; padding-bottom: 4px; margin: 22px 0 10px; color: #374151; }
        .muted { color: #6b7280; }
        .headline { margin-bottom: 4px; }
        .tags { margin-top: 4px; }
        .item { margin-bottom: 12px; }
        .item-title { font-weight: bold; }
        .item-meta { color: #6b7280; font-size: 11px; }
        .cats span { display: inline-block; }
        .cat { margin-bottom: 6px; }
        .cat-name { font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ $profile->name }}</h1>
    @if($location)
        <div class="muted headline">{{ $location }}</div>
    @endif
    <div class="muted tags">
        @if($availability)<span>Disponibilidade: {{ $availability }}</span>@endif
        @if($availability && $workModes) &nbsp;|&nbsp; @endif
        @if($workModes)<span>Modalidade: {{ $workModes }}</span>@endif
    </div>

    @if($profile->description)
        <h2>Sobre</h2>
        <div>{{ $profile->description }}</div>
    @endif

    @if(count($experiences))
        <h2>Experiência</h2>
        @foreach($experiences as $experience)
            <div class="item">
                <div class="item-title">{{ $experience->role }} — {{ $experience->company_name }}</div>
                <div class="item-meta">
                    {{ $experience->start_date?->format('m/Y') }} –
                    {{ $experience->end_date?->format('m/Y') ?? 'Atual' }}
                </div>
                <div>{{ $experience->activities }}</div>
            </div>
        @endforeach
    @endif

    @if(count($education))
        <h2>Formação</h2>
        @foreach($education as $item)
            <div class="item">
                <div class="item-title">{{ $item->course_name }}</div>
                <div class="item-meta">
                    {{ $item->institution }} · {{ $item->start_year }} – {{ $item->end_year ?? 'Atual' }}
                </div>
            </div>
        @endforeach
    @endif

    @if(count($categories))
        <h2>Habilidades</h2>
        <div class="cats">
            @foreach($categories as $category)
                <div class="cat">
                    <span class="cat-name">{{ $category->name }}:</span>
                    <span>{{ $category->skills->pluck('name')->implode(', ') }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @if(count($services))
        <h2>Serviços</h2>
        @foreach($services as $service)
            <div class="item">
                <div class="item-title">{{ $service->title }}</div>
                <div>{{ $service->description }}</div>
            </div>
        @endforeach
    @endif

    @if(!empty($profile->languages))
        <h2>Idiomas</h2>
        @foreach($profile->languages as $language)
            <div>
                {{ $language['language'] ?? '' }}
                @php $level = LanguageLevel::tryFrom($language['level'] ?? ''); @endphp
                @if($level)<span class="muted">— {{ $level->label() }}</span>@endif
            </div>
        @endforeach
    @endif
</body>
</html>
