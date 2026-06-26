{{-- Erba radicata: ogni pianta ha bulbo + radici filamentose nel suolo + fili.
     SVG inline generato. La parte sotto la "linea suolo" (y=158) finisce nella terra. --}}
@php
    $base = 158; // linea del suolo (y)
    $blade = function (float $x, float $ty, float $lean, float $w = 7) use ($base) {
        $cy = ($base + $ty) / 2;
        return 'M '.($x - $w).' '.$base.' '
             .'Q '.($x + $lean - 1).' '.$cy.' '.($x + $lean).' '.$ty.' '
             .'Q '.($x + $lean + 1).' '.$cy.' '.($x + $w).' '.$base.' Z';
    };
@endphp
<svg {{ $attributes->merge(['class' => 'grass']) }} viewBox="0 0 1920 180"
     preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false"
     xmlns="http://www.w3.org/2000/svg">

    {{-- strato dietro: fili semplici, per densità --}}
    <g fill="#05612E" fill-opacity=".4">
        @for ($i = 0, $x = 14; $x < 1930; $i++, $x += 52)
            @php $ty = 80 - (($i * 11) % 40); $ln = ((($i) % 3) - 1) * 8; @endphp
            <path d="{{ $blade($x, $ty, $ln, 5) }}" />
        @endfor
    </g>

    {{-- piante davanti: radici + bulbo + fili --}}
    @for ($i = 0, $x = 30; $x < 1930; $i++, $x += 70)
        @php
            $h = 70 + (($i * 19) % 52);
            $tip = $base - $h;
            $lean = ((($i + 1) % 3) - 1) * 9;
            $bx = $x + intval(round($lean * 0.5));   // bulbo+radici seguono la pendenza dei fili
            $by = $base + 6;   // centro bulbo
            $bb = $base + 15;  // fondo bulbo
        @endphp
        {{-- radici filamentose nel suolo --}}
        <g stroke="#a78458" stroke-width="1.4" fill="none" stroke-linecap="round" opacity=".85">
            <path d="M {{ $bx }} {{ $bb - 2 }} q -5 7 -8 14" />
            <path d="M {{ $bx }} {{ $bb - 2 }} q 0 8 -1 15" />
            <path d="M {{ $bx }} {{ $bb - 2 }} q 5 7 8 14" />
        </g>
        {{-- bulbo --}}
        <path d="M {{ $bx }} {{ $base - 3 }} C {{ $bx - 8 }} {{ $base + 2 }} {{ $bx - 7 }} {{ $by + 4 }} {{ $bx }} {{ $bb }} C {{ $bx + 7 }} {{ $by + 4 }} {{ $bx + 8 }} {{ $base + 2 }} {{ $bx }} {{ $base - 3 }} Z"
              fill="#ece0c2" />
        {{-- fili che escono dal bulbo --}}
        <g fill="#09B355">
            <path d="{{ $blade($x, $tip, $lean) }}" />
            <path d="{{ $blade($x, $tip + 22, $lean - 13, 5) }}" />
            <path d="{{ $blade($x, $tip + 18, $lean + 13, 5) }}" />
        </g>
    @endfor

    {{-- punte neon d'accento --}}
    <g fill="#0DFF78">
        <path d="{{ $blade(380, $base - 122, -6, 5) }}" />
        <path d="{{ $blade(1000, $base - 130, 4, 5) }}" />
        <path d="{{ $blade(1540, $base - 120, -4, 5) }}" />
    </g>
</svg>
