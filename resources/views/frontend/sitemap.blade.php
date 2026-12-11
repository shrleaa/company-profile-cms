{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>{{ route('about') }}</loc>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('services.index') }}</loc>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('portfolios.index') }}</loc>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('posts.index') }}</loc>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('contact') }}</loc>
        <priority>0.7</priority>
    </url>
    @foreach($services as $service)
        <url>
            <loc>{{ route('services.show', $service->slug) }}</loc>
            <lastmod>{{ optional($service->updated_at)->toAtomString() ?? now()->toAtomString() }}</lastmod>
        </url>
    @endforeach
    @foreach($portfolios as $portfolio)
        <url>
            <loc>{{ route('portfolios.show', $portfolio->slug) }}</loc>
            <lastmod>{{ optional($portfolio->updated_at)->toAtomString() ?? now()->toAtomString() }}</lastmod>
        </url>
    @endforeach
    @foreach($posts as $post)
        <url>
            <loc>{{ route('posts.show', $post->slug) }}</loc>
            <lastmod>{{ optional($post->updated_at)->toAtomString() ?? now()->toAtomString() }}</lastmod>
        </url>
    @endforeach
</urlset>