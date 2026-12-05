<?php

use App\Http\Controllers\Web\SitemapController;
use App\Http\Controllers\Web\SpaController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

// Server maintenance for hosting without a terminal: /_maintenance/{token}/{task}.
// Token: DEPLOY_TOKEN in .env (32+ characters), or the first-setup token below, which stops working after 12 Dec 2026.
// Only the setup token's SHA-256 is stored, so this public file does not reveal it.
Route::get('/_maintenance/{token}/{task}', function (string $token, string $task) {
    $secret = (string) env('DEPLOY_TOKEN', '');
    $envOk = strlen($secret) >= 32 && hash_equals($secret, $token);
    $setupOk = now()->lt('2026-12-12') && hash_equals('5b8326bc855a295b262699025653f504af5d222f069473a0bca818e820f04940', hash('sha256', $token));
    abort_unless($envOk || $setupOk, 404);
    @set_time_limit(300);
    $out = [];
    $artisan = function (string $command, array $args = []) use (&$out) {
        try {
            $code = Artisan::call($command, $args);
            $out[] = "php artisan {$command} (exit {$code})\n".trim(Artisan::output());
        } catch (Throwable $e) {
            $out[] = "php artisan {$command} FAILED: ".$e->getMessage();
        }
    };

    // Folder changes only from the real web entry point (public_html/index.php), never from tests or the CLI
    $fromWeb = basename((string) request()->server('SCRIPT_FILENAME')) === 'index.php';

    // "all" = everything a fresh upload needs, in order
    foreach ($task === 'all' ? ['link', 'clear', 'permissions', 'doctor'] : [$task] as $step) {
        if (in_array($step, ['link', 'permissions'], true) && ! $fromWeb) {
            $out[] = "{$step}: skipped (not running from the website)";
        } elseif ($step === 'link') {
            // Web folder (where index.php runs, e.g. public_html) → storage/app/public
            $target = storage_path('app/public');
            $link = dirname((string) request()->server('SCRIPT_FILENAME')).'/storage';
            if (is_link($link) && readlink($link) === $target) {
                $out[] = "{$link} already points to {$target}";
            } else {
                if (is_link($link)) {
                    unlink($link);
                } elseif (file_exists($link)) {
                    $old = $link.'-old-'.date('YmdHis');
                    rename($link, $old);
                    $out[] = "Renamed the old folder to {$old}";
                }
                $out[] = @symlink($target, $link) ? "Linked {$link} -> {$target}" : "Could not create {$link} (symlink is disabled on this server)";
            }
            $out[] = is_dir($link.'/projects') ? 'Uploads are reachable (projects/ found)' : 'WARNING: no projects/ folder in '.$target;
            $artisan('storage:link');
        } elseif ($step === 'clear') {
            $artisan('optimize:clear');
        } elseif ($step === 'migrate') {
            $artisan('migrate', ['--force' => true]);
        } elseif ($step === 'doctor') {
            $artisan('site:doctor');
        } elseif ($step === 'permissions') {
            // Folders 755, files 644 (links are skipped, not followed)
            $changed = 0;
            foreach (array_unique([base_path(), dirname((string) request()->server('SCRIPT_FILENAME'))]) as $root) {
                $items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::SELF_FIRST);
                foreach ($items as $item) {
                    if ($item->isLink()) {
                        continue;
                    }
                    $mode = $item->isDir() ? 0755 : 0644;
                    if ((fileperms($item->getPathname()) & 0777) !== $mode && @chmod($item->getPathname(), $mode)) {
                        $changed++;
                    }
                }
            }
            $out[] = "Permissions fixed on {$changed} files and folders";
        }
    }

    return response(implode("\n\n", $out)."\n", 200, ['Content-Type' => 'text/plain; charset=utf-8', 'X-Robots-Tag' => 'noindex']);
})->where('task', 'all|link|clear|migrate|doctor|permissions');

// Every other non-API path serves the Vue SPA (with localized server-side meta).
Route::get('/{any?}', SpaController::class)->where('any', '^(?!api/|api$|storage/|sanctum/|up$|build/).*$');
