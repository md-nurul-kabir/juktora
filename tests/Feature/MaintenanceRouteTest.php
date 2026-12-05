<?php

afterEach(fn () => putenv('DEPLOY_TOKEN'));

it('is off without a deploy token and refuses a wrong one', function () {
    putenv('DEPLOY_TOKEN');
    $this->get('/_maintenance/anything-at-all-anything-at-all-123/doctor')->assertNotFound();

    putenv('DEPLOY_TOKEN='.str_repeat('a', 40));
    $this->get('/_maintenance/'.str_repeat('b', 40).'/doctor')->assertNotFound();
    $this->get('/_maintenance/short/doctor')->assertNotFound();
});

it('refuses a short deploy token even when it matches', function () {
    putenv('DEPLOY_TOKEN=short-token');
    $this->get('/_maintenance/short-token/doctor')->assertNotFound();
});

it('runs a known task with the right token', function () {
    putenv('DEPLOY_TOKEN='.str_repeat('a', 40));
    $this->get('/_maintenance/'.str_repeat('a', 40).'/doctor')
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex')
        ->assertSee('php artisan site:doctor');
});

it('runs every setup task with "all"', function () {
    putenv('DEPLOY_TOKEN='.str_repeat('a', 40));
    $this->get('/_maintenance/'.str_repeat('a', 40).'/all')
        ->assertOk()
        ->assertSee('link: skipped (not running from the website)')
        ->assertSee('php artisan optimize:clear')
        ->assertSee('permissions: skipped (not running from the website)')
        ->assertSee('php artisan site:doctor');
    expect(is_dir(storage_path()))->toBeTrue();
});
