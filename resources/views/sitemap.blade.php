<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($urls as $url => $lastModified)
    <url>
        <loc>{{ $url }}</loc>
@if ($lastModified)
        <lastmod>{{ $lastModified->toAtomString() }}</lastmod>
@endif
    </url>
@endforeach
</urlset>
