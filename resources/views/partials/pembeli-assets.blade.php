<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link rel="preload" as="image" type="image/webp" fetchpriority="high"
      href="{{ asset('images/hero.d21e3ff407.webp') }}" />
<link rel="stylesheet" href="{{ asset('css/pembeli.css') }}?v={{ filemtime(public_path('css/pembeli.css')) }}" />

@php($fontsUrl = 'https://fonts.googleapis.com/css?family=Alfa+Slab+One%7CGurajada%7CFunnel+Sans:wght@400;500;600;700&display=swap')
<link rel="preload" as="style" href="{{ $fontsUrl }}" onload="this.onload=null;this.rel='stylesheet'" />
<noscript><link rel="stylesheet" href="{{ $fontsUrl }}" /></noscript>
