<?php echo '<?xml version="1.0" encoding="UTF-8"?>' ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <url>
        <loc>{{{ url("/#!") . '/' }}}</loc>
        <lastmod>{{{ date('Y-m-d') }}}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1</priority>
    </url>

    <url>
        <loc>{{{ url("/#!/contact") }}}</loc>
        <lastmod>{{{ date('Y-m-d') }}}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.9</priority>
    </url>

    <url>
        <loc>{{{ url("/#!/villas") }}}</loc>
        <lastmod>{{{ date('Y-m-d') }}}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.5</priority>
    </url>

    <url>
        <loc>{{{ url("/#!/villas/map") }}}</loc>
        <lastmod>{{{ date('Y-m-d') }}}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.4</priority>
    </url>

@foreach ($properties as $p)
    <url>
        <loc>{{{ url("/#!/{$p->slug}") }}}</loc>
        <lastmod>{{{ substr($p->updated_at, 0, 10) }}}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.7</priority>
    </url>

    <url>
        <loc>{{{ url("/#!/{$p->slug}/rates") }}}</loc>
        <lastmod>{{{ substr($p->updated_at, 0, 10) }}}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.4</priority>
    </url>

    <url>
        <loc>{{{ url("/#!/{$p->slug}/reviews") }}}</loc>
        <lastmod>{{{ substr($p->updated_at, 0, 10) }}}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.4</priority>
    </url>
@endforeach

    <url>
        <loc>{{{ url("/#!/specials") }}}</loc>
        <lastmod>{{{ date('Y-m-d') }}}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.5</priority>
    </url>

@foreach ($specials as $s)
    <url>
        <loc>{{{ url("/#!/specials/{$s->slug}") }}}</loc>
        <lastmod>{{{ substr($s->updated_at, 0, 10) }}}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.6</priority>
    </url>
@endforeach

    <url>
        <loc>{{{ url("/#!/blog") }}}</loc>
        <lastmod>{{{ date('Y-m-d') }}}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.8</priority>
    </url>

@foreach ($posts as $p)
    <url>
        <loc>{{{ url("/#!/blog/{$p->slug}") }}}</loc>
        <lastmod>{{{ substr($p->updated_at, 0, 10) }}}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
@endforeach

@foreach ($pages as $p)
    <url>
        <loc>{{{ url("/#!/about/{$p->slug}") }}}</loc>
        <lastmod>{{{ substr($p->updated_at, 0, 10) }}}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.6</priority>
    </url>
@endforeach

</urlset>
