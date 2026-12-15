<svg {{ $attributes->merge(['class' => 'grimoire-clover']) }}
     viewBox="-25 -25 50 50" fill="currentColor"
     stroke="#14110f" stroke-width="1" xmlns="http://www.w3.org/2000/svg">
    @for ($i = 0; $i < 5; $i++)
        <path transform="rotate({{ $i * 72 }})"
              d="M0 -3 C -4 -8 -9 -13 -5.5 -19 C -3.5 -22 0 -20 0 -17 C 0 -20 3.5 -22 5.5 -19 C 9 -13 4 -8 0 -3 Z"/>
    @endfor
</svg>