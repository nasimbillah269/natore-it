{{--
  Page SEO tags. Use inside @section('title'):
    @include('partials.seo', [
      'title'       => '...',               // <title>, ~60 characters
      'description' => '...',               // meta description, ~155 characters
      'keywords'    => '...',               // comma separated
      'url'         => route('erpSoftware'),
      'image'       => asset('images/...'), // optional, defaults to the site logo
      'software'    => [                    // optional: adds SoftwareApplication schema
        'name' => 'Garments ERP Software', 'category' => 'BusinessApplication', 'features' => ['...'],
      ],
    ])
--}}
@php
  $seoSite  = App\General::site();
  $seoImage = $image ?? asset('images/'.$seoSite->logo);
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}" />
<meta name="keywords" content="{{ $keywords }}" />
<meta property="og:type" content="website" />
<meta property="og:site_name" content="{{ $seoSite->name }}" />
<meta property="og:locale" content="en_US" />
<meta property="og:title" content="{{ $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:image" content="{{ $seoImage }}" />
<meta property="og:url" content="{{ $url }}" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $title }}" />
<meta name="twitter:description" content="{{ $description }}" />
<meta name="twitter:image" content="{{ $seoImage }}" />
@isset($software)
<script type="application/ld+json">
{!! json_encode([
  '@context'            => 'https://schema.org',
  '@type'               => 'SoftwareApplication',
  'name'                => $software['name'],
  'description'         => $description,
  'url'                 => $url,
  'image'               => $seoImage,
  'applicationCategory' => $software['category'] ?? 'BusinessApplication',
  'operatingSystem'     => 'Web browser (Windows, macOS, Linux, Android, iOS)',
  'featureList'         => $software['features'] ?? [],
  'inLanguage'          => 'en',
  'provider'            => [
    '@type'     => 'Organization',
    'name'      => $seoSite->name,
    'url'       => url('/'),
    'logo'      => asset('images/'.$seoSite->logo),
    'telephone' => '+8801628092045',
    'address'   => [
      '@type'           => 'PostalAddress',
      'streetAddress'   => 'House 7, Road 14/C, Sector 4, Uttara',
      'addressLocality' => 'Dhaka',
      'postalCode'      => '1230',
      'addressCountry'  => 'BD',
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
  '@context'        => 'https://schema.org',
  '@type'           => 'BreadcrumbList',
  'itemListElement' => [
    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
    ['@type' => 'ListItem', 'position' => 2, 'name' => $software['name'], 'item' => $url],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endisset
