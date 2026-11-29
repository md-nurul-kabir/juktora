<?php

use App\Support\ContactLinks;

it('normalises WhatsApp numbers', function (?string $raw, ?string $expected) {
    expect(ContactLinks::whatsappDigits($raw))->toBe($expected);
})->with([
    ['01933190565', '8801933190565'],
    ['+880 1933-190565', '8801933190565'],
    ['8801933190565', '8801933190565'],
    ['1933190565', '8801933190565'],
    ['+880 1408-512395', '8801408512395'],
    ['garbage', null],
    ['12345', null],
    [null, null],
]);

it('builds wa.me links with an optional prefilled text', function () {
    expect(ContactLinks::whatsapp('01933190565'))->toBe('https://wa.me/8801933190565')
        ->and(ContactLinks::whatsapp('01933190565', 'Hi there'))->toBe('https://wa.me/8801933190565?text=Hi%20there')
        ->and(ContactLinks::whatsapp('abc'))->toBeNull();
});

it('builds tel: links', function () {
    expect(ContactLinks::phoneHref('+880 1408512395'))->toBe('tel:+8801408512395')
        ->and(ContactLinks::phoneHref('01933-190565'))->toBe('tel:01933190565')
        ->and(ContactLinks::phoneHref(''))->toBeNull();
});
