<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SitePage;
use App\Models\TeamMember;
use App\Support\SiteSettings;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/** Deletes files on the public disk that no database record references. */
class PruneMedia extends Command
{
    protected $signature = 'media:prune {--dry-run : List orphaned files without deleting them}';

    protected $description = 'Remove orphaned uploaded files from the public disk';

    private const DIRECTORIES = ['projects', 'team', 'clients', 'branding', 'pages', 'posts', 'editor'];

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $referenced = collect()
            ->merge(ProjectImage::pluck('path'))->merge(ProjectImage::pluck('thumb_path'))
            ->merge(TeamMember::pluck('photo'))->merge(Client::pluck('logo'))
            ->merge(SitePage::pluck('hero_image'))->merge(Post::pluck('cover_image'))
            ->merge(Setting::whereIn('key', SiteSettings::imageKeys())->pluck('value'))
            ->filter()->flip();

        // Inline editor images referenced from any rich-text field.
        $html = collect()
            ->merge(Post::all()->flatMap(fn ($p) => $p->getTranslations('body')))
            ->merge(SitePage::all()->flatMap(fn ($p) => $p->getTranslations('body')))
            ->merge(Service::all()->flatMap(fn ($s) => $s->getTranslations('description')))
            ->merge(Project::all()->flatMap(fn ($p) => $p->getTranslations('description')))
            ->implode(' ');

        $orphans = collect(self::DIRECTORIES)
            ->flatMap(fn ($dir) => $disk->allFiles($dir))
            ->reject(fn ($file) => $referenced->has($file) || str_contains($html, $file) || basename($file) === '.gitignore')
            ->values();

        foreach ($orphans as $file) {
            $this->line(($this->option('dry-run') ? '[dry-run] ' : 'deleted ').$file);
        }
        if (! $this->option('dry-run')) {
            $disk->delete($orphans->all());
        }
        $this->info($orphans->count().' orphaned file(s)'.($this->option('dry-run') ? ' found.' : ' removed.'));

        return self::SUCCESS;
    }
}
