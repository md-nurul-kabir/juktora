<?php

use App\Support\SiteDomain;

it('follows the host of APP_URL, without www', function (string $url, string $domain) {
    expect(SiteDomain::resolve($url))->toBe($domain);
})->with([
    ['https://juktora.tech', 'juktora.tech'],
    ['https://www.juktora.tech/', 'juktora.tech'],
    ['https://juktora.com', 'juktora.com'],
    ['https://WWW.Juktora.com/bn', 'juktora.com'],
]);

it('falls back to juktora.tech for local addresses', function (?string $url) {
    expect(SiteDomain::resolve($url))->toBe('juktora.tech');
})->with([['http://localhost:8000'], ['http://127.0.0.1:8010'], [''], [null]]);

it('lets SITE_DOMAIN override APP_URL', function () {
    expect(SiteDomain::resolve('https://juktora.tech', ' Juktora.com '))->toBe('juktora.com')
        ->and(SiteDomain::resolve('https://juktora.tech', ''))->toBe('juktora.tech');
});
