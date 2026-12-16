<svg class="scene" viewBox="0 0 640 480" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Tiga pelamar kerja membawa tas berjalan menuju gedung perusahaan yang sedang membuka lowongan">
  <defs>
    <pattern id="winA" width="18" height="20" patternUnits="userSpaceOnUse"><rect x="5" y="5" width="8" height="9" rx="2" fill="#fff" opacity=".75"/></pattern>
    <pattern id="winB" width="22" height="24" patternUnits="userSpaceOnUse"><rect x="6" y="6" width="10" height="12" rx="2" fill="#FFC233" opacity=".85"/></pattern>
  </defs>
  <circle cx="330" cy="240" r="222" fill="#FFE9A8"/>
  <circle cx="330" cy="240" r="150" fill="#FFD65C" opacity=".45"/>
  <g><animateTransform attributeName="transform" type="translate" values="0 0;46 0;0 0" dur="22s" repeatCount="indefinite"/>
    <ellipse cx="120" cy="92" rx="46" ry="14" fill="#fff"/><ellipse cx="150" cy="80" rx="30" ry="14" fill="#fff"/></g>
  <g><animateTransform attributeName="transform" type="translate" values="0 0;-40 0;0 0" dur="26s" repeatCount="indefinite"/>
    <ellipse cx="500" cy="64" rx="40" ry="12" fill="#fff" opacity=".9"/><ellipse cx="528" cy="55" rx="26" ry="12" fill="#fff" opacity=".9"/></g>
  {{-- gedung latar --}}
  <rect x="40" y="250" width="76" height="160" rx="8" fill="#CFCBF5"/><rect x="40" y="250" width="76" height="160" rx="8" fill="url(#winA)"/>
  <rect x="124" y="296" width="60" height="114" rx="8" fill="#B8B3EE"/><rect x="124" y="296" width="60" height="114" rx="8" fill="url(#winA)"/>
  <rect x="300" y="276" width="90" height="134" rx="8" fill="#CFCBF5"/><rect x="300" y="276" width="90" height="134" rx="8" fill="url(#winA)"/>
  {{-- gedung perusahaan --}}
  <rect x="420" y="140" width="190" height="270" rx="12" fill="#1E1B4B"/>
  <rect x="436" y="222" width="154" height="96" fill="url(#winB)"/>
  <g><animate attributeName="opacity" values="1;.72;1" dur="2.4s" repeatCount="indefinite"/>
    <rect x="448" y="162" width="134" height="40" rx="10" fill="#FFC233"/>
    <text x="515" y="189" text-anchor="middle" font-family="Bricolage Grotesque, sans-serif" font-weight="800" font-size="19" fill="#1E1B4B">DIBUKA</text></g>
  <path d="M488 410 V364 a27 27 0 0 1 54 0 V410 Z" fill="#FFC233"/><circle cx="531" cy="388" r="2.6" fill="#1E1B4B"/>
  {{-- tanah --}}
  <rect x="0" y="410" width="640" height="70" fill="#2E2A6B"/>
  <line x1="0" y1="412" x2="640" y2="412" stroke="#47429A" stroke-width="3"/>
  <line x1="0" y1="466" x2="640" y2="466" stroke="#FFC233" stroke-width="4" stroke-dasharray="22 16" opacity=".8">
    <animate attributeName="stroke-dashoffset" values="0;-76" dur="3s" repeatCount="indefinite"/></line>
  {{-- pelamar --}}
  <x-walker y="430" :begin="-4.6" skin="#C68B59" shirt="#F25C54" pants="#2E2A6B" hijab="#8E7CF0" bag="backpack" bagc="#FFC233"/>
  <x-walker y="440" :begin="0" skin="#E0A87A" shirt="#14A38B" pants="#2E2A6B" hair="#2B1B12" bag="briefcase" bagc="#B5651D"/>
  <x-walker y="452" :begin="-9.3" skin="#8D5A3B" shirt="#FFFFFF" pants="#47429A" hair="#111" bag="tote" bagc="#F25C54"/>
</svg>
