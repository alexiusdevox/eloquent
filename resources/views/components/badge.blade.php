@props(['tone' => 'eu']) {{-- eu = conforme (verde), non-eu = extra-UE (rosso) --}}

<span {{ $attributes->merge(['class' => 'badge '.($tone === 'eu' ? 'ok' : 'ko')]) }}>{{ $slot }}</span>
