{{-- JSON-LD SearchAction 结构化数据 --}}
{{-- 使用方式: @include('niuren.boxcode::Home.partials.json-ld-search-action', ['searchUrl' => url(boxcode_url('/search'))]) --}}
@php
    $targetSearchUrl = $searchUrl ?? url(boxcode_url('/search'));
    $siteName = config('apps.niuren.boxcode.site_name', '盒码');
@endphp
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "WebSite",
    "name": "{{ $siteName }}",
    "url": "{{ url(boxcode_url()) }}",
    "potentialAction": {
        "@type": "SearchAction",
        "target": {
            "@type": "EntryPoint",
            "urlTemplate": "{{ $targetSearchUrl }}?q={search_term_string}"
        },
        "query-input": "required name=search_term_string"
    }
}
</script>