<?php

use App\PortfolioUrl;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

foreach (Config::array('portfolio.projects') as $kind => $project) {
    Route::view('/work/'.$project['slug'], 'portfolio.study', ['kind' => $kind, 'project' => $project])
        ->name('work.'.$kind);
}

Route::view('/work/intelligent-class-scheduling-system', 'portfolio.scheduling')->name('work.scheduling');
Route::view('/sitemap.xml', 'portfolio.sitemap', [], 200, ['Content-Type' => 'application/xml; charset=UTF-8'])->name('sitemap');
Route::get('/robots.txt', fn (): Response => response(
    "User-agent: *\nDisallow:\n\nSitemap: ".PortfolioUrl::forRoute('sitemap')."\n",
    200,
    ['Content-Type' => 'text/plain; charset=UTF-8'],
))->name('robots');
