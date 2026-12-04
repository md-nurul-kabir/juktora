<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/** Environment health check for uploads and URLs. Exit code 1 when a check fails. */
class SiteDoctor extends Command
{
    protected $signature = 'site:doctor {--public-path= : Override the public directory (testing)}';

    protected $description = 'Check storage symlink, permissions, image libraries, PHP upload limits and APP_URL';

    public function handle(): int
    {
        $failures = 0;
        $check = function (bool $ok, string $label, string $fix = '') use (&$failures) {
            $this->line(($ok ? '<info>  ✓ </info>' : '<error>  ✗ </error>').' '.$label);
            if (! $ok) {
                $failures++;
                if ($fix) {
                    $this->line('      <comment>Fix:</comment> '.$fix);
                }
            }
        };

        $publicPath = $this->option('public-path') ?: public_path();
        $link = rtrim($publicPath, '/'.DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'storage';
        $target = Storage::disk('public')->path('');
        // Functional check (works for symlinks and Windows junctions): a probe file
        // written to the disk must be visible through public/storage.
        $probe = '.doctor-'.bin2hex(random_bytes(4));
        Storage::disk('public')->put($probe, 'ok');
        $linked = is_file($link.DIRECTORY_SEPARATOR.$probe);
        Storage::disk('public')->delete($probe);
        $check($linked, 'public/storage links to storage/app/public', 'php artisan storage:link');

        $check(is_writable(storage_path()) && is_writable($target), 'storage/ and storage/app/public are writable', 'Give the web server user write access to storage/ and bootstrap/cache/');
        $check(is_writable(base_path('bootstrap/cache')), 'bootstrap/cache is writable', 'chmod -R ug+rw bootstrap/cache');

        $gd = extension_loaded('gd') && function_exists('imagewebp');
        $check($gd || extension_loaded('imagick'), 'GD (with WebP) or Imagick is installed'.($gd ? ' [GD]' : ''), 'Install php-gd (with webp) or php-imagick');
        $check(extension_loaded('fileinfo'), 'fileinfo extension is enabled', 'Enable extension=fileinfo in php.ini');
        $check(extension_loaded('exif'), 'exif extension is enabled (auto-rotation of phone photos)', 'Enable extension=exif in php.ini');

        $bytes = fn (string $v) => (int) $v * match (strtolower(substr(trim($v), -1))) {
            'g' => 1024 ** 3, 'm' => 1024 ** 2, 'k' => 1024, default => 1
        };
        $upload = (string) ini_get('upload_max_filesize');
        $post = (string) ini_get('post_max_size');
        $check($bytes($upload) >= 6 * 1024 ** 2, "upload_max_filesize = $upload (needs ≥ 6M)", 'Set upload_max_filesize = 8M in php.ini');
        $check($bytes($post) >= 8 * 1024 ** 2, "post_max_size = $post (needs ≥ 8M)", 'Set post_max_size = 12M in php.ini');
        $check((int) ini_get('max_file_uploads') >= 1, 'max_file_uploads = '.ini_get('max_file_uploads').' (uploads are sent one file per request)');

        $url = (string) config('app.url');
        $scheme = parse_url($url, PHP_URL_SCHEME);
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $example = 'https://'.config('site.domain');
        $check(in_array($scheme, ['http', 'https'], true) && $host, "APP_URL = $url", "Set APP_URL to the public URL, e.g. $example");
        if (app()->environment('production')) {
            $check($scheme === 'https', 'APP_URL uses https in production', "Use $example");
            $check(! config('app.debug'), 'APP_DEBUG is false in production', 'Set APP_DEBUG=false');
            // Admin sign-in fails quietly when these do not match the site address, e.g. after moving domains.
            $apex = (string) preg_replace('/^www\./', '', $host);
            $stateful = array_map(fn ($d) => strtolower(trim((string) $d)), (array) config('sanctum.stateful'));
            $check(in_array($host, $stateful, true), "SANCTUM_STATEFUL_DOMAINS includes $host (admin sign-in)", "Set SANCTUM_STATEFUL_DOMAINS=$apex,www.$apex");
            $cookie = ltrim(strtolower((string) config('session.domain')), '.');
            $check(
                $cookie === '' || str_ends_with('.'.$host, '.'.$cookie),
                $cookie === '' ? 'SESSION_DOMAIN is empty (cookies use the site address)' : "SESSION_DOMAIN .$cookie matches $host",
                "Set SESSION_DOMAIN=.$apex, or leave it empty"
            );
        }
        $check(rtrim((string) config('filesystems.disks.public.url'), '/') === rtrim($url, '/').'/storage', 'Public disk URL matches APP_URL/storage');

        $this->newLine();
        $failures ? $this->error("$failures check(s) failed.") : $this->info('All checks passed.');

        return $failures ? self::FAILURE : self::SUCCESS;
    }
}
