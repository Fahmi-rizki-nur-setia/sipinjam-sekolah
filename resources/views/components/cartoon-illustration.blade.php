@props(['type' => 'mascot-box', 'class' => 'w-32 h-32'])

@if($type === 'mascot-box')
<svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class . ' cartoon-float']) }}>
    <path d="M166.5 52.3C183.2 75.8 189.4 108.9 175.6 134.5C161.8 160.1 128 178.2 94.5 181.6C61 185 27.8 173.7 15.2 149.8C2.6 125.9 10.6 89.4 30.1 62.7C49.6 36 80.6 19.1 108.9 21.4C137.2 23.7 149.8 28.8 166.5 52.3Z" fill="#E7F4F5"/>
    <rect x="46" y="84" width="108" height="74" rx="16" fill="#F4CD75" stroke="#164E63" stroke-width="4.5"/>
    <path d="M46 106H154" stroke="#164E63" stroke-width="4.5"/>
    <rect x="86" y="96" width="28" height="20" rx="6" fill="#FFFFFF" stroke="#164E63" stroke-width="4"/>
    <circle cx="76" cy="130" r="4.5" fill="#164E63"/>
    <circle cx="124" cy="130" r="4.5" fill="#164E63"/>
    <path d="M92 134C95 139 105 139 108 134" stroke="#164E63" stroke-width="4" stroke-linecap="round"/>
    <circle cx="67" cy="136" r="5" fill="#EF927E" opacity="0.7"/>
    <circle cx="133" cy="136" r="5" fill="#EF927E" opacity="0.7"/>
    <rect x="64" y="42" width="18" height="42" rx="4" transform="rotate(-12 64 42)" fill="#65B8D0" stroke="#164E63" stroke-width="4"/>
    <path d="M118 44L132 48L122 84L108 80L118 44Z" fill="#EF927E" stroke="#164E63" stroke-width="4"/>
    <path d="M121 35L132 48L118 44L121 35Z" fill="#F8F6EF" stroke="#164E63" stroke-width="3.5"/>
    <path d="M158 46L161 53L168 56L161 59L158 66L155 59L148 56L155 53L158 46Z" fill="#F4CD75" stroke="#164E63" stroke-width="2.5"/>
</svg>
@else
<svg viewBox="0 0 200 180" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class . ' cartoon-float']) }}>
    <ellipse cx="100" cy="154" rx="64" ry="12" fill="#E7F4F5"/>
    <rect x="48" y="56" width="84" height="66" rx="14" fill="#FFFFFF" stroke="#164E63" stroke-width="4.5"/>
    <path d="M64 78H112M64 94H98" stroke="#65B8D0" stroke-width="4.5" stroke-linecap="round"/>
    <circle cx="128" cy="104" r="28" fill="#B9E4EF" stroke="#164E63" stroke-width="4.5"/>
    <path d="M148 124L168 144" stroke="#164E63" stroke-width="6.5" stroke-linecap="round"/>
    <circle cx="121" cy="100" r="3" fill="#164E63"/>
    <circle cx="135" cy="100" r="3" fill="#164E63"/>
    <path d="M123 111C126 108 130 108 133 111" stroke="#164E63" stroke-width="3.5" stroke-linecap="round"/>
</svg>
@endif
