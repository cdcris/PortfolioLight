<?php

use Dom\HTMLDocument;

beforeEach(function () {
    config([
        'app.url' => 'https://portfolio.test',
        'portfolio.contact_email' => null,
        'portfolio.profiles' => [],
        'portfolio.scheduling_record_url' => null,
        'portfolio.search_console_token' => null,
    ]);
});

test('homepage identifies the engineer and excludes unpublished contacts from search metadata', function () {
    $response = $this->get('/?ref=search');

    $response->assertOk()
        ->assertSee('<link rel="canonical" href="https://portfolio.test/">', false)
        ->assertSeeText('Contact email coming soon')
        ->assertDontSee('mailto:')->assertDontSee('google-site-verification');

    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
    $profile = json_decode($document->querySelector('script[type="application/ld+json"]')->textContent, true, flags: JSON_THROW_ON_ERROR);

    expect($profile['@type'])->toBe('ProfilePage');
    expect($profile['mainEntity'])->toMatchArray([
        '@type' => 'Person',
        'name' => 'Crisly Dela Cruz',
        'jobTitle' => 'AI Engineer',
        'image' => 'https://portfolio.test/images/portfolio/cris.webp',
    ])->not->toHaveKey('sameAs');
});

test('published contacts and profile metadata use the configured identities', function () {
    config([
        'portfolio.contact_email' => 'contact@example.org',
        'portfolio.profiles' => ['GitHub' => 'https://example.org/profile'],
        'portfolio.search_console_token' => 'sample-verification-token',
    ]);

    $response = $this->get('/');

    $response->assertOk()->assertSee('mailto:contact@example.org')->assertSee('href="https://example.org/profile"', false)
        ->assertSee('<meta name="google-site-verification" content="sample-verification-token">', false);
    $document = HTMLDocument::createFromString($response->getContent(), LIBXML_NOERROR);
    $profile = json_decode($document->querySelector('script[type="application/ld+json"]')->textContent, true, flags: JSON_THROW_ON_ERROR);
    expect($profile['mainEntity']['sameAs'])->toBe(['https://example.org/profile']);
});

test('sitemap entries lead to linked pages with matching canonical URLs and distinct metadata', function () {
    $paths = ['/', '/work/folio-rag-chatbot', '/work/signal-competitive-research', '/work/sentry-crawler-dashboard', '/work/relay-workflow-automation', '/work/intelligent-class-scheduling-system'];
    $this->get('/robots.txt')->assertOk()->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertContent("User-agent: *\nDisallow:\n\nSitemap: https://portfolio.test/sitemap.xml\n");
    $sitemap = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $xml = simplexml_load_string($sitemap->getContent());
    $xml->registerXPathNamespace('sm', 'http://www.sitemaps.org/schemas/sitemap/0.9');
    expect(array_map('strval', $xml->xpath('/sm:urlset/sm:url/sm:loc')))
        ->toEqualCanonicalizing(array_map(fn (string $path): string => 'https://portfolio.test'.$path, $paths));

    $home = $this->get('/');
    $titles = [];
    $descriptions = [];
    foreach ($paths as $path) {
        $page = $this->get($path.'?source=test')->assertOk();
        $document = HTMLDocument::createFromString($page->getContent(), LIBXML_NOERROR);
        expect($document->querySelector('link[rel="canonical"]')->getAttribute('href'))->toBe('https://portfolio.test'.$path);
        $titles[] = $document->querySelector('title')->textContent;
        $descriptions[] = $document->querySelector('meta[name="description"]')->getAttribute('content');
        if ($path !== '/') {
            $home->assertSee('href="'.$path.'"', false);
            $page->assertSeeText('Illustrative');
        }
    }
    expect($titles)->not->toContain('')->toBe(array_unique($titles));
    expect($descriptions)->not->toContain('')->toBe(array_unique($descriptions));
    $this->get('/work/missing-study')->assertNotFound();
});

test('scheduling evidence links appear when a public record is supplied', function () {
    $this->get('/work/intelligent-class-scheduling-system')->assertOk()->assertSeeText('No. 2022-1084')->assertSeeText('public copy of the registration record is pending');
    config(['portfolio.scheduling_record_url' => 'https://example.org/registration']);

    $this->get('/work/intelligent-class-scheduling-system')->assertOk()->assertSee('href="https://example.org/registration"', false)->assertDontSeeText('registration record is pending');
});
