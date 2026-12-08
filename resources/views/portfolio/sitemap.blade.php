<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ \App\PortfolioUrl::forRoute('home') }}</loc></url>
    @foreach (array_keys(config('portfolio.projects')) as $kind)
        <url><loc>{{ \App\PortfolioUrl::forRoute('work.'.$kind) }}</loc></url>
    @endforeach
    <url><loc>{{ \App\PortfolioUrl::forRoute('work.scheduling') }}</loc></url>
</urlset>
