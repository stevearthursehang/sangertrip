<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class MediaGallery extends Model
{
    use LogsActivity;

    protected $table = 'media_gallery';

    protected $fillable = [
        'admin_id',
        'title',
        'type',
        'file_url',
        'description',
        'social_facebook',
        'social_instagram',
        'social_xtwitter',
        'published',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'type', 'published'])
            ->logOnlyDirty();
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
