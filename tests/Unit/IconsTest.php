<?php

it('keeps the backend icon allow-list aligned with the shared fixture', function () {
    expect(config('site.icons'))->toEqual(json_decode(file_get_contents(__DIR__.'/../fixtures/icons.json'), true));
});
