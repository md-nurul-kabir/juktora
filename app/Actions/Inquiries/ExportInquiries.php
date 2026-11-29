<?php

namespace App\Actions\Inquiries;

use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportInquiries
{
    public const COLUMNS = ['reference', 'created_at', 'type', 'status', 'locale', 'name', 'email', 'phone', 'company', 'service_slug', 'plan_slug', 'budget', 'timeline', 'message', 'source_page', 'auto_reply_status', 'admin_notes'];

    public function handle(Builder $query): StreamedResponse
    {
        $filename = 'inquiries-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Bengali correctly
            fputcsv($out, self::COLUMNS, escape: '\\');
            $query->clone()->orderByDesc('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, array_map(fn ($c) => self::safe($c === 'created_at' ? $row->created_at?->toDateTimeString() : $row->{$c}), self::COLUMNS), escape: '\\');
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Neutralise spreadsheet formula injection. */
    private static function safe(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
