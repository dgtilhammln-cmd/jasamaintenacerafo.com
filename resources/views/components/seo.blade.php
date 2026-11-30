{{--
    SEO, AEO, & GEO Schema Component
    Renders Meta Tags, OpenGraph, Twitter Cards, and Linked @graph JSON-LD Schema
--}}
@php
    $seoData        = $seo        ?? [];
    $schemaData     = $schema     ?? null;
    $breadcrumbData = $breadcrumbs ?? [];
    $configuredUrl  = rtrim((string) config('app.url'), '/');
    $appUrl         = (!empty($configuredUrl) && !str_contains($configuredUrl, 'localhost'))
                        ? $configuredUrl
                        : request()->getSchemeAndHttpHost();

    // Helper closure to decode HTML entities (&amp; -> &) and trim string content
    $cleanText = function($text) {
        if ($text === null || $text === '') return '';
        return trim(html_entity_decode((string) $text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    };

    // Detect Page Context
    $isHomePage       = request()->is('/');
    $isContactPage    = request()->is('kontak') || request()->is('contact');
    $isArticleDetail  = (request()->routeIs('articles.show') || request()->is('articles/*')) && isset($article) && ($article instanceof \App\Models\Article);

    // Global Phone & Location Fallbacks
    $primaryWaModel   = \App\Models\WaSetting::primary() ?? \App\Models\WaSetting::where('is_active', true)->first();
    $rawWaPhone       = $primaryWaModel?->nomor_wa ?? \App\Models\Setting::get('company_whatsapp', \App\Models\Setting::get('phone', '081805890181'));
    $cleanWa          = preg_replace('/[^0-9]/', '', $rawWaPhone);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $defaultPhoneIntl = '+' . ltrim($cleanWa, '+');

    $globalStreet     = \App\Models\Setting::get('address_full', \App\Models\Setting::get('address_street', 'Jl. Tenggilis Lama IV No. 54'));
    $globalCity       = \App\Models\Setting::get('address_city', 'Surabaya');
    $globalProv       = \App\Models\Setting::get('address_province', 'Jawa Timur');
    $globalPostal     = \App\Models\Setting::get('address_postal', '60292');

    // Dynamic settings from DB
    $companyName      = $cleanText(\App\Models\Setting::get('company_name', 'PT. Mardika Sarana Engineering'));
    if (empty($companyName)) $companyName = 'PT. Mardika Sarana Engineering';

    $companyLegalName = $cleanText(\App\Models\Setting::get('company_legal_name', 'PT. Mardika Sarana Engineering'));
    if (empty($companyLegalName)) $companyLegalName = 'PT. Mardika Sarana Engineering';

    $companyTagline   = $cleanText(\App\Models\Setting::get('company_tagline', 'Jasa Konstruksi Kelistrikan & Maintenance Transformator'));
    if (empty($companyTagline)) $companyTagline = 'Jasa Konstruksi Kelistrikan & Maintenance Transformator';

    // Address & City/Province (Surabaya, Jawa Timur default)
    $seoCity          = \App\Models\Setting::get('address_city_name');
    $rawCity          = !empty(trim($seoCity)) ? $seoCity : $globalCity;
    $addressCity      = $cleanText((is_numeric($rawCity) || preg_match('/^[0-9]+$/', trim($rawCity))) ? 'Surabaya' : $rawCity);
    if (empty($addressCity)) $addressCity = 'Surabaya';

    $seoProv          = \App\Models\Setting::get('address_province_name');
    $rawProvince      = !empty(trim($seoProv)) ? $seoProv : $globalProv;
    $addressProvince  = $cleanText((is_numeric($rawProvince) || preg_match('/^[0-9]+$/', trim($rawProvince))) ? 'Jawa Timur' : $rawProvince);
    if (empty($addressProvince)) $addressProvince = 'Jawa Timur';

    $seoStreet        = \App\Models\Setting::get('address_street_full');
    $addressStreet    = $cleanText(!empty(trim($seoStreet)) ? $seoStreet : $globalStreet);
    if (empty($addressStreet)) $addressStreet = 'Jl. Tenggilis Lama IV No. 54';

    $seoPostal        = \App\Models\Setting::get('address_postal_code');
    $addressPostal    = $cleanText(!empty(trim($seoPostal)) ? $seoPostal : $globalPostal);
    if (empty($addressPostal)) $addressPostal = '60292';

    // Phone International Format
    $seoPhoneIntl     = \App\Models\Setting::get('phone_international');
    $phoneIntl        = $cleanText(!empty(trim($seoPhoneIntl)) ? $seoPhoneIntl : $defaultPhoneIntl);
    if (empty($phoneIntl)) $phoneIntl = '+6281805890181';

    $companyEmail     = $cleanText(\App\Models\Setting::get('email', 'office@mse.co.id'));

    // Geo Coordinates Fix (Surabaya MSE default: -7.3184288, 112.7540263)
    $rawLat           = trim(\App\Models\Setting::get('geo_latitude', ''));
    $rawLng           = trim(\App\Models\Setting::get('geo_longitude', ''));
    $hasValidGeo      = is_numeric($rawLat) && is_numeric($rawLng) && (float)$rawLat != 0;
    $geoLat           = $hasValidGeo ? (float)$rawLat : -7.3184288;
    $geoLng           = $hasValidGeo ? (float)$rawLng : 112.7540263;

    // Google Maps URL (hasMap) Fix
    $hasMapUrl        = $cleanText(\App\Models\Setting::get('google_maps_url', ''));
    if (empty($hasMapUrl) || str_contains($hasMapUrl, 'maps.google.com/?cid=')) {
        $hasMapUrl    = '';
    }

    // SEO Attributes
    $priceRange       = $cleanText(\App\Models\Setting::get('seo_price_range', ''));
    $seoSlogan        = $cleanText(\App\Models\Setting::get('seo_slogan', 'Solusi Kelistrikan & Maintenance Transformator Terpercaya'));
    $foundingDate     = $cleanText(\App\Models\Setting::get('seo_founding_date', '1982'));
    $founderName      = $cleanText(\App\Models\Setting::get('seo_founder_name', 'PT. Mardika Sarana Engineering'));

    $knowsAboutRaw    = \App\Models\Setting::get('seo_knows_about', 'Maintenance Trafo, Filtrasi Minyak Trafo Online, Purifikasi Oli Trafo, Gardu Induk GIS AIS, Testing Commissioning, Overhaul Trafo, Konstruksi Kelistrikan');
    $knowsAboutArr    = array_values(array_filter(array_map($cleanText, explode(',', $knowsAboutRaw))));

    $areaServedRaw    = \App\Models\Setting::get('seo_area_served', 'Surabaya, Jawa Timur, Indonesia');
    $areaServedItems  = array_values(array_filter(array_map($cleanText, explode(',', $areaServedRaw))));

    $areaServedEntities = [];
    foreach ($areaServedItems as $areaItem) {
        $lowerArea = strtolower($areaItem);
        if (str_contains($lowerArea, 'indonesia') || in_array($lowerArea, ['id', 'nasional', 'se-indonesia', 'republik indonesia'])) {
            $hasIndo = false;
            foreach ($areaServedEntities as $ase) {
                if ($ase['@type'] === 'Country') { $hasIndo = true; break; }
            }
            if (!$hasIndo) {
                $areaServedEntities[] = ['@type' => 'Country', 'name' => 'Indonesia'];
            }
        } elseif (str_contains($lowerArea, 'jawa') || str_contains($lowerArea, 'provinsi') || str_contains($lowerArea, 'region')) {
            $areaServedEntities[] = ['@type' => 'AdministrativeArea', 'name' => $areaItem];
        } else {
            $areaServedEntities[] = ['@type' => 'City', 'name' => $areaItem];
        }
    }

    // SameAs Array Fix (Include verified official MSE socials)
    $officialSocials  = [
        'https://instagram.com/ptmardikasaranaengineering',
        'https://tiktok.com/@mardikasaranaengineering',
        'https://www.facebook.com/profile.php?id=100065040881949'
    ];
    $sameAsRaw        = \App\Models\Setting::get('seo_same_as_urls', '');
    $sameAsArr        = $officialSocials;
    if (!empty($sameAsRaw)) {
        $lines = explode("\n", $sameAsRaw);
        foreach ($lines as $line) {
            $line = trim($line);
            if (!empty($line) && filter_var($line, FILTER_VALIDATE_URL)) {
                if (str_contains($line, 'wa.me') || str_contains($line, 'whatsapp.com')) continue;
                if ($line !== $appUrl && $line !== $appUrl . '/' && !str_contains($line, 'maps.app.goo.gl') && !in_array($line, $sameAsArr)) {
                    $sameAsArr[] = $line;
                }
            }
        }
    }

    // Title & Description Fix (Homepage ideal: 55-60 chars)
    $rawTitle         = $cleanText($seoData['title'] ?? '');
    if (empty($rawTitle)) {
        $rawTitle = $isHomePage ? 'Jasa Maintenance & Purifikasi Oli Trafo Surabaya | PT MSE' : ($companyName . ($companyTagline ? ' | ' . $companyTagline : ''));
    }
    $siteTitle        = $rawTitle;

    $rawDesc          = $cleanText($seoData['description'] ?? '');
    if (empty($rawDesc)) {
        $rawDesc = $companyName . ' - ' . $companyTagline . '. Layanan konstruksi gardu induk, filtrasi minyak trafo online, testing commissioning bersertifikat ISO sejak 1982.';
    }
    $siteDescription  = $rawDesc;

    $rawCanonical     = $seoData['canonical'] ?? url()->current();
    $canonical        = preg_replace('#^https?://[^/]+#', $appUrl, $rawCanonical);
    $canonical        = rtrim($canonical, '/');
    if ($canonical === $appUrl . '' || empty($canonical)) {
        $canonical = $appUrl;
    }

    $logoPath         = \App\Models\Setting::get('logo');
    $logoUrl          = $logoPath ? $appUrl . '/storage/' . ltrim($logoPath, '/') : $appUrl . '/favicon.ico';

    $rawOg = $seoData['og_image'] ?? null;
    if (empty($rawOg) && isset($service)) {
        $rawOg = !empty($service->og_image)
            ? asset('storage/' . ltrim($service->og_image, '/'))
            : (!empty($service->image)
                ? asset('storage/' . ltrim($service->image, '/'))
                : $service->image_url);
    }
    if (empty($rawOg)) {
        // High quality 1200x630 transformer hero banner fallback, NOT logo
        $rawOg = $appUrl . '/images/about-featured-default.jpg';
    }

    $ogImage          = preg_match('#^https?://#', $rawOg)
                          ? preg_replace('#^https?://[^/]+#', $appUrl, $rawOg)
                          : $appUrl . '/' . ltrim($rawOg, '/');

    // Store FAQs (Only shown on Homepage & Contact page)
    $faqRaw = \App\Models\Setting::get('seo_faq_json');
    $faqItems = [];
    if (!empty($faqRaw)) {
        $faqItems = is_string($faqRaw) ? json_decode($faqRaw, true) : $faqRaw;
    }
    if (!is_array($faqItems) || count($faqItems) === 0) {
        $faqItems = [
            [
                'question' => 'Apa saja layanan yang disediakan PT. Mardika Sarana Engineering?',
                'answer'   => 'Kami menyediakan jasa konstruksi gardu induk GIS/AIS, filtrasi minyak transformator online tanpa pemadaman, testing & commissioning proteksi kelistrikan, serta pengujian laboratorium minyak isolasi.',
                'show'     => '1'
            ],
            [
                'question' => 'Apakah proses filtrasi minyak trafo memerlukan pemadaman listrik?',
                'answer'   => 'Tidak, dengan teknologi High Vacuum Oil Purifier modern kami, proses purifikasi dan degasifikasi minyak isolasi dapat dilakukan secara online (live transformer) tanpa harus memadamkan operasional pabrik atau gardu.',
                'show'     => '1'
            ],
            [
                'question' => 'Apakah PT. Mardika Sarana Engineering melayani proyek di luar Jawa?',
                'answer'   => 'Ya, tim engineer kami melayani survei, commissioning, dan pekerjaan pemeliharaan transformator di seluruh wilayah Indonesia dari Sabang sampai Merauke.',
                'show'     => '1'
            ],
            [
                'question' => 'Bagaimana cara berkonsultasi atau meminta penawaran teknis?',
                'answer'   => 'Anda dapat menghubungi tim teknis kami melalui WhatsApp di ' . $phoneIntl . ', email ke office@mse.co.id, atau melalui form kontak di website kami.',
                'show'     => '1'
            ]
        ];
    }
@endphp

<title>{{ $siteTitle }}</title>
<meta name="description" content="{{ $siteDescription }}">
@php
    $currentHost = request()->getHost();
    $isSubdomain = str_contains($currentHost, 'hvmdigital.id') || str_contains($currentHost, 'ngrok') || str_contains($currentHost, 'local');
    $defaultRobots = $isSubdomain ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    $robotsDirective = $seoData['robots'] ?? $defaultRobots;

    $computedOgAlt = $companyName . ' - ' . $companyTagline;
    if ($isArticleDetail && isset($article) && !empty($article->title)) {
        $computedOgAlt = $article->title;
    } elseif (isset($service) && !empty($service->name)) {
        $computedOgAlt = $service->name . ' - ' . $companyName;
    } elseif (!empty($seoData['title'])) {
        $computedOgAlt = $seoData['title'];
    }
@endphp
<meta name="robots" content="{{ $robotsDirective }}">
<link rel="canonical" href="{{ $canonical }}">

@if(\App\Models\Setting::get('google_search_console'))
    {!! \App\Models\Setting::get('google_search_console') !!}
@endif

{{-- Open Graph --}}
<meta property="og:type"         content="{{ $seoData['og_type'] ?? 'website' }}">
<meta property="og:title"        content="{{ $siteTitle }}">
<meta property="og:description"  content="{{ $siteDescription }}">
<meta property="og:image"            content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
<meta property="og:image:width"      content="1200">
<meta property="og:image:height"     content="630">
<meta property="og:image:alt"        content="{{ $computedOgAlt }}">
<meta property="og:url"              content="{{ $canonical }}">
<meta property="og:site_name"        content="{{ $companyName }}">
<meta property="og:locale"           content="id_ID">

{{-- Twitter Card --}}
<meta name="twitter:card"            content="summary_large_image">
<meta name="twitter:title"           content="{{ $siteTitle }}">
<meta name="twitter:description"     content="{{ $siteDescription }}">
<meta name="twitter:image"           content="{{ $ogImage }}">
<meta name="twitter:image:alt"       content="{{ $computedOgAlt }}">

{{-- Geo Meta Tags (Local SEO - Surabaya, Jawa Timur) --}}
<meta name="geo.region"    content="ID-JI">
<meta name="geo.placename" content="{{ $addressCity }}, {{ $addressProvince }}, Indonesia">
<meta name="geo.position"  content="{{ $geoLat }};{{ $geoLng }}">
<meta name="ICBM"          content="{{ $geoLat }}, {{ $geoLng }}">

{{-- ═════════════════════════════════════════════════════════════════════════════
     CONNECTED @GRAPH SCHEMA.ORG (SEO, AEO & GEO ENTITY GRAPH)
═════════════════════════════════════════════════════════════════════════════ --}}
@php
$graph = [];

// 1. WebSite Entity
$graph[] = [
    '@type'       => 'WebSite',
    '@id'         => $appUrl . '/#website',
    'url'         => $appUrl,
    'name'        => $companyName,
    'description' => $companyTagline,
    'publisher'   => ['@id' => $appUrl . '/#organization']
];

// 2. WebPage Entity
$webPageEntity = [
    '@type'       => 'WebPage',
    '@id'         => $canonical . '/#webpage',
    'url'         => $canonical,
    'name'        => $siteTitle,
    'isPartOf'    => ['@id' => $appUrl . '/#website'],
    'about'       => ['@id' => $appUrl . '/#organization'],
    'description' => $siteDescription,
    'inLanguage'  => 'id-ID'
];

if ($isArticleDetail && isset($article)) {
    $webPageEntity['mainEntity'] = ['@id' => $canonical . '/#article'];
}

$graph[] = $webPageEntity;

// 3. Organization / LocalBusiness & BlogPosting Entities
if ($isArticleDetail && isset($article)) {
    // Concise Organization publisher reference for articles
    $graph[] = [
        '@type'     => 'Organization',
        '@id'       => $appUrl . '/#organization',
        'name'      => $companyName,
        'legalName' => $companyLegalName,
        'url'       => $appUrl,
        'logo'      => [
            '@type' => 'ImageObject',
            '@id'   => $appUrl . '/#logo',
            'url'   => $logoUrl
        ],
        'telephone' => $phoneIntl,
        'email'     => $companyEmail,
        'sameAs'    => $sameAsArr
    ];

    // BlogPosting Schema for Article Detail
    $artImgUrl = !empty($article->image) ? $appUrl . '/storage/' . ltrim($article->image, '/') : $ogImage;
    $pubDate   = $article->published_at ? \Carbon\Carbon::parse($article->published_at)->toIso8601String() : \Carbon\Carbon::parse($article->created_at)->toIso8601String();
    $modDate   = \Carbon\Carbon::parse($article->updated_at)->toIso8601String();

    $blogPostingEntity = [
        '@type'            => 'BlogPosting',
        '@id'              => $canonical . '/#article',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonical . '/#webpage'],
        'headline'         => $cleanText($article->title),
        'description'      => $cleanText($article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content ?? ''), 160)),
        'articleBody'      => $cleanText(strip_tags($article->content ?? '')),
        'inLanguage'       => 'id-ID',
        'datePublished'    => $pubDate,
        'dateModified'     => $modDate,
        'wordCount'        => str_word_count(strip_tags($article->content ?? '')),
        'image'            => [
            '@type'  => 'ImageObject',
            'url'    => $artImgUrl,
            'width'  => 1200,
            'height' => 675
        ],
        'author'           => [
            '@type' => 'Organization',
            'name'  => $cleanText($article->author ?? $companyName),
            'url'   => $appUrl
        ],
        'publisher'        => [
            '@type' => 'Organization',
            '@id'   => $appUrl . '/#organization',
            'name'  => $companyName,
            'url'   => $appUrl,
            'logo'  => [
                '@type' => 'ImageObject',
                'url'   => $logoUrl
            ]
        ]
    ];

    if (!empty($article->category)) {
        $blogPostingEntity['articleSection'] = $cleanText($article->category);
    }

    $graph[] = $blogPostingEntity;

    // Optional Article Specific FAQs (ONLY if specifically present on the article)
    $articleFaqs = $article->faqs ?? [];
    $validArticleFaqs = array_filter($articleFaqs, fn($f) => !empty($f['q']) && !empty($f['a']));
    if (!empty($validArticleFaqs)) {
        $faqEntities = [];
        foreach ($validArticleFaqs as $f) {
            $faqEntities[] = [
                '@type'          => 'Question',
                'name'           => $cleanText($f['q']),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $cleanText($f['a'])
                ]
            ];
        }
        if (count($faqEntities) > 0) {
            $graph[] = [
                '@type'      => 'FAQPage',
                '@id'        => $canonical . '/#faq',
                'mainEntity' => $faqEntities
            ];
        }
    }

} else {
    // On Homepage, Contact, and General Pages: Output Full LocalBusiness / Engineering Entity
    $bizTypeRaw = \App\Models\Setting::get('seo_business_type');
    $bizTypes = ['LocalBusiness', 'ProfessionalService', 'GeneralContractor'];
    if (!empty($bizTypeRaw)) {
        if (str_starts_with(trim($bizTypeRaw), '[')) {
            $parsed = json_decode($bizTypeRaw, true);
            if (is_array($parsed) && count($parsed) > 0) {
                $filtered = array_values(array_filter($parsed, fn($t) => !in_array($t, ['HomeGoodsStore', 'Store', 'Electrician'])));
                if (!empty($filtered)) {
                    $bizTypes = $filtered;
                }
            }
        } elseif (!in_array(trim($bizTypeRaw), ['HomeGoodsStore', 'Store', 'Electrician'])) {
            $bizTypes = trim($bizTypeRaw);
        }
    }

    $localBusinessEntity = [
        '@type'         => $bizTypes,
        '@id'           => $appUrl . '/#organization',
        'name'          => $companyName,
        'legalName'     => $companyLegalName,
        'alternateName' => $companyName,
        'description'   => $companyTagline,
        'url'           => $appUrl,
        'logo'          => [
            '@type' => 'ImageObject',
            '@id'   => $appUrl . '/#logo',
            'url'   => $logoUrl
        ],
        'image'         => [
            '@type' => 'ImageObject',
            '@id'   => $appUrl . '/#logo',
            'url'   => $logoUrl
        ],
        'telephone'     => $phoneIntl,
        'email'         => $companyEmail,
        'priceRange'    => $priceRange,
        'slogan'        => $seoSlogan,
        'foundingDate'  => $foundingDate,
        'knowsAbout'    => $knowsAboutArr,
        'areaServed'    => $areaServedEntities,
        'sameAs'        => $sameAsArr,
        'hasMap'        => $hasMapUrl,
        'address'       => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $addressStreet,
            'addressLocality' => $addressCity,
            'addressRegion'   => $addressProvince,
            'postalCode'      => $addressPostal,
            'addressCountry'  => 'ID'
        ]
    ];

    if ($hasValidGeo) {
        $localBusinessEntity['geo'] = [
            '@type'     => 'GeoCoordinates',
            'latitude'  => (float) $geoLat,
            'longitude' => (float) $geoLng
        ];
    }

    $localBusinessEntity['openingHoursSpecification'] = [
        [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens'     => '08:00',
            'closes'    => '17:00'
        ],
        [
            '@type'     => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Saturday'],
            'opens'     => '08:00',
            'closes'    => '13:00'
        ]
    ];

    $localBusinessEntity['contactPoint'] = [
        [
            '@type'             => 'ContactPoint',
            'contactType'       => 'customer service',
            'telephone'         => $phoneIntl,
            'availableLanguage' => ['Indonesian', 'English']
        ]
    ];

    if (!empty($founderName)) {
        $localBusinessEntity['founder'] = [
            '@type' => 'Person',
            'name'  => $founderName
        ];
    }

    // AggregateRating ONLY on Homepage IF valid numeric values exist
    if ($isHomePage) {
        $ratingVal   = \App\Models\Setting::get('seo_rating_value');
        $ratingCount = \App\Models\Setting::get('seo_rating_count');
        if (!empty($ratingVal) && !empty($ratingCount) && is_numeric($ratingVal) && is_numeric($ratingCount) && (float)$ratingVal > 0 && (int)$ratingCount > 0) {
            $localBusinessEntity['aggregateRating'] = [
                '@type'       => 'AggregateRating',
                'ratingValue' => (float) $ratingVal,
                'reviewCount' => (int) $ratingCount
            ];
        }
    }

    $graph[] = $localBusinessEntity;

    // FAQPage schema on Homepage & Contact page
    if ($isHomePage || $isContactPage) {
        $faqEntities = [];
        foreach ($faqItems as $item) {
            if (!is_array($item)) continue;
            $shouldShow = ($item['show'] ?? '1');
            if ($shouldShow == '1' || $shouldShow === 'on' || $shouldShow === true) {
                $qText = $cleanText($item['question'] ?? ($item['q'] ?? ($item['name'] ?? '')));
                $aText = $cleanText($item['answer'] ?? ($item['a'] ?? ($item['acceptedAnswer'] ?? '')));
                if (!empty($qText) && !empty($aText)) {
                    $faqEntities[] = [
                        '@type'          => 'Question',
                        'name'           => $qText,
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => $aText
                        ]
                    ];
                }
            }
        }
        if (count($faqEntities) > 0) {
            $graph[] = [
                '@type'      => 'FAQPage',
                '@id'        => $appUrl . '/#faq',
                'mainEntity' => $faqEntities
            ];
        }
    }
}

$fullGraphJson = json_encode([
    '@context' => 'https://schema.org',
    '@graph'   => $graph
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
@endphp

<script type="application/ld+json">
{!! $fullGraphJson !!}
</script>

{{-- Additional custom schema string if provided --}}
@if(!empty($schemaData))
<script type="application/ld+json">{!! $schemaData !!}</script>
@endif

{{-- BreadcrumbList --}}
@if(!empty($breadcrumbData))
@php
    $bcItems = [];
    foreach ($breadcrumbData as $idx => $crumb) {
        $cName = $cleanText($crumb['name'] ?? '');
        $cUrl  = preg_replace('#^https?://[^/]+#', $appUrl, $crumb['url'] ?? '');
        if (!empty($cName) && !empty($cUrl)) {
            $bcItems[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $cName,
                'item'     => $cUrl,
            ];
        }
    }
    if (count($bcItems) > 0) {
        $bcJson = json_encode([
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $bcItems,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    } else {
        $bcJson = null;
    }
@endphp
@if($bcJson)
<script type="application/ld+json">{!! $bcJson !!}</script>
@endif
@endif
