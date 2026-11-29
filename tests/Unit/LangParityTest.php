<?php

function flatKeys(array $array, string $prefix = ''): array
{
    $keys = [];
    foreach ($array as $key => $value) {
        is_array($value) ? $keys = [...$keys, ...flatKeys($value, "$prefix$key.")] : $keys[] = "$prefix$key";
    }

    return $keys;
}

it('has the same backend translation keys in English and Bengali', function (string $file) {
    $en = require lang_path("en/$file.php");
    $bn = require lang_path("bn/$file.php");
    expect(flatKeys($bn))->toEqualCanonicalizing(flatKeys($en));
    foreach (flatKeys($bn) as $key) {
        expect(data_get($bn, $key))->not->toBe('', "bn $file.$key is empty");
    }
})->with(['inquiry', 'media', 'site']);

it('keeps the same :placeholders in both languages', function () {
    foreach (['inquiry', 'media', 'site'] as $file) {
        $en = require lang_path("en/$file.php");
        $bn = require lang_path("bn/$file.php");
        foreach (flatKeys($en) as $key) {
            preg_match_all('/:[a-z_]+/', (string) data_get($en, $key), $a);
            preg_match_all('/:[a-z_]+/', (string) data_get($bn, $key), $b);
            expect($b[0])->toEqualCanonicalizing($a[0]);
        }
    }
});

it('uses Latin digits in Bengali option labels', function () {
    $bn = require lang_path('bn/inquiry.php');
    foreach ([...array_values($bn['budgets']), ...array_values($bn['timelines'])] as $label) {
        expect(preg_match('/[০-৯]/u', $label))->toBe(0);
    }
});
