<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContentReportStatus;
use Database\Factories\ContentReportFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Str;

class ContentReport extends Model
{
    /** @use HasFactory<ContentReportFactory> */
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'reportable_type',
        'reportable_id',
        'reason',
        'status',
        'handled_by',
        'handled_at',
    ];

    /** @var array<string, string> */
    protected $casts = [
        'status' => ContentReportStatus::class,
        'handled_at' => 'datetime',
    ];

    /** @return BelongsTo<User, $this> */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /** @return BelongsTo<User, $this> */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /** @return MorphTo<Model, $this> */
    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    /** Short label of the reported content kind, for the admin queue. */
    public function reportedContentKind(): string
    {
        return match (true) {
            $this->reportable instanceof Post => 'Postingan',
            $this->reportable instanceof Comment => 'Komentar',
            $this->reportable instanceof Event => 'Acara',
            default => 'Konten',
        };
    }

    /** Short excerpt of the reported content, for the admin queue. */
    public function reportedContentSummary(): string
    {
        $reportable = $this->reportable;

        return match (true) {
            $reportable instanceof Post, $reportable instanceof Comment => Str::limit($reportable->body, 120),
            $reportable instanceof Event => Str::limit($reportable->title, 120),
            default => 'Konten tidak tersedia.',
        };
    }
}
