<?= '<?xml version="1.0" encoding="UTF-8" ?>' ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    @foreach($blogs as $item)
         <url>
             <loc>{{ url('blog/'.$item->url) }}</loc>
{{--             <xhtml:link rel="alternate" hreflang="fa" href="{{ url('product/asrop-'.$product->id.'/'.$product->product_url) }}" />--}}

             <priority>1</priority>
             <image:image>
                 <image:loc>{{ url('files/thumbnails/'.$item->image_url) }}</image:loc>
                 <image:caption>{{ $item->title }}</image:caption>
             </image:image>
             <changefreq>weekly</changefreq>
         </url>
    @endforeach
</urlset>
