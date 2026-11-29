<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = ['reference', 'type', 'locale', 'name', 'email', 'phone', 'company', 'service_slug', 'plan_slug', 'budget', 'timeline', 'message', 'source_page', 'status', 'admin_notes', 'auto_reply_status', 'admin_notified_at', 'ip_address', 'user_agent'];

    protected function casts(): array
    {
        return ['admin_notified_at' => 'datetime'];
    }

    public static function referenceFor(int $id): string
    {
        return 'JT-'.str_pad((string) $id, 6, '0', STR_PAD_LEFT);
    }
}
