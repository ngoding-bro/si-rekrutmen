@props(['y' => 440, 'begin' => 0, 'dur' => 14, 'skin' => '#E0A87A', 'shirt' => '#14A38B', 'pants' => '#2E2A6B',
    'hair' => '#2B1B12', 'bag' => 'briefcase', 'bagc' => '#B5651D', 'hijab' => null, 'scale' => .9])
<g transform="translate(0,{{ $y }})">
  <g>
    <animateTransform attributeName="transform" type="translate" values="40 0;500 0" dur="{{ $dur }}s" begin="{{ $begin }}s" repeatCount="indefinite"/>
    <g>
      <animate attributeName="opacity" values="0;1;1;0" keyTimes="0;0.06;0.9;1" dur="{{ $dur }}s" begin="{{ $begin }}s" repeatCount="indefinite"/>
      <ellipse cx="0" cy="3" rx="26" ry="5" fill="#1E1B4B" opacity=".18"/>
      <g>
        <animateTransform attributeName="transform" type="translate" values="0 0;0 -4;0 0" dur=".62s" repeatCount="indefinite"/>
        <g transform="scale({{ $scale }})">
          {{-- lengan belakang --}}
          <g opacity=".8"><animateTransform attributeName="transform" type="rotate" values="-22 0 -124;22 0 -124;-22 0 -124" dur=".9s" repeatCount="indefinite"/>
            <rect x="-4.5" y="-126" width="9" height="48" rx="4.5" fill="{{ $shirt }}"/><circle cx="0" cy="-78" r="5.5" fill="{{ $skin }}"/></g>
          {{-- kaki belakang --}}
          <g opacity=".85"><animateTransform attributeName="transform" type="rotate" values="24 0 -70;-24 0 -70;24 0 -70" dur=".9s" repeatCount="indefinite"/>
            <rect x="-6" y="-72" width="12" height="64" rx="6" fill="{{ $pants }}"/><rect x="-5" y="-11" width="17" height="11" rx="5.5" fill="#1E1B4B"/></g>
          @if($bag === 'backpack')
            <rect x="-32" y="-132" width="20" height="46" rx="9" fill="{{ $bagc }}"/>
            <rect x="-30" y="-108" width="16" height="12" rx="4" fill="#00000026"/>
          @endif
          {{-- badan --}}
          <rect x="-17" y="-134" width="34" height="68" rx="15" fill="{{ $shirt }}"/>
          @if($bag === 'backpack')<rect x="-9" y="-132" width="6" height="38" rx="3" fill="{{ $bagc }}"/>@endif
          {{-- kaki depan --}}
          <g><animateTransform attributeName="transform" type="rotate" values="-24 0 -70;24 0 -70;-24 0 -70" dur=".9s" repeatCount="indefinite"/>
            <rect x="-6" y="-72" width="12" height="64" rx="6" fill="{{ $pants }}"/><rect x="-5" y="-11" width="17" height="11" rx="5.5" fill="#1E1B4B"/></g>
          {{-- kepala --}}
          <rect x="-4" y="-144" width="10" height="12" fill="{{ $skin }}"/>
          @if($hijab)
            <circle cx="1" cy="-151" r="19" fill="{{ $hijab }}"/>
            <path d="M-18 -146 Q-21 -118 -6 -116 L12 -116 Q23 -119 20 -146 Z" fill="{{ $hijab }}"/>
            <circle cx="4" cy="-151" r="11.5" fill="{{ $skin }}"/>
          @else
            <circle cx="2" cy="-152" r="15" fill="{{ $skin }}"/>
            <path d="M-13 -151 A15 15 0 0 1 17 -151 Q2 -161 -13 -151 Z" fill="{{ $hair }}"/>
          @endif
          <circle cx="9" cy="-152" r="1.8" fill="#23214A"/>
          @if($bag === 'tote')
            <path d="M6 -130 L-20 -96" stroke="{{ $bagc }}" stroke-width="4" stroke-linecap="round"/>
            <rect x="-36" y="-102" width="36" height="32" rx="6" fill="{{ $bagc }}"/><rect x="-36" y="-92" width="36" height="3" fill="#00000026"/>
          @endif
          {{-- lengan depan --}}
          <g>
            @if($bag === 'briefcase')
              <animateTransform attributeName="transform" type="rotate" values="6 0 -124;-6 0 -124;6 0 -124" dur=".9s" repeatCount="indefinite"/>
            @else
              <animateTransform attributeName="transform" type="rotate" values="22 0 -124;-22 0 -124;22 0 -124" dur=".9s" repeatCount="indefinite"/>
            @endif
            <rect x="-4.5" y="-126" width="9" height="48" rx="4.5" fill="{{ $shirt }}"/><circle cx="0" cy="-78" r="5.5" fill="{{ $skin }}"/>
            @if($bag === 'briefcase')
              <path d="M-5 -80 v-8 h12 v8" fill="none" stroke="#6B3E12" stroke-width="3" stroke-linecap="round"/>
              <rect x="-17" y="-80" width="38" height="28" rx="4" fill="{{ $bagc }}"/><rect x="-17" y="-68" width="38" height="3" fill="#00000026"/>
            @endif
          </g>
        </g>
      </g>
    </g>
  </g>
</g>
