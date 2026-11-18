{{-- JSON-LD BreadcrumbList 结构化数据 --}}
{{-- 使用方式: @include('niuren.boxcode::Home.partials.json-ld-breadcrumb', ['breadcrumbItems' => [['name' => '首页', 'url' => url(boxcode_url())], ['name' => '分类', 'url' => url(boxcode_url('/pc/developer-tools'))]]]) --}}
@if(!empty($breadcrumbItems))
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
        @foreach($breadcrumbItems as $index => $item)
        {
            "@type": "ListItem",
            "position": {{ $index + 1 }},
            "name": "{{ $item['name'] }}",
            "item": "{{ $item['url'] }}"
        }@if(!$loop->last),@endif
        @endforeach
    ]
}
</script>
@endif