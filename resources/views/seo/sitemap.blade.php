<?= '<?xml version="1.0" encoding="UTF-8" ?>' ?>

<sitemapindex  xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

    <sitemap>
        <loc>{{ url('sitemap-category.xml') }}</loc>
        <lastmod><?= date('Y-m-d') ?></lastmod>
    </sitemap>

    <?php
    $n_blog=$blog/100;
    $n_blog=ceil($n_blog)+1;

    ?>
    @for($i=1;$i<$n_blog;$i++)
        <sitemap>
            <loc>{{ url('blog/'.$i.'/sitemap-blogs.xml') }}</loc>
            <lastmod><?= date('Y-m-d') ?></lastmod>
        </sitemap>
    @endfor
</sitemapindex>
