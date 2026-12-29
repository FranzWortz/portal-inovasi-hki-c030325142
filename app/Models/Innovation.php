<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable([
    'title',
    'slug',
    'inventor',
    'ip_type',
    'registration_number',
    'status',
    'submission_date',
    'summary',
    'image_path',
])]
class Innovation extends Model
{
    use HasFactory;

    public const IP_TYPES = [
        'Paten',
        'Hak Cipta',
        'Merek',
        'Desain Industri',
    ];

    public const STATUSES = [
        'Draft',
        'Diajukan',
        'Terdaftar',
        'Granted',
        'Ditolak',
    ];

    public const STATUS_STYLES = [
        'Granted' => 'bg-status-granted-bg text-status-granted',
        'Terdaftar' => 'bg-status-terdaftar-bg text-status-terdaftar',
        'Diajukan' => 'bg-status-diajukan-bg text-status-diajukan',
        'Draft' => 'bg-status-draft-bg text-status-draft',
        'Ditolak' => 'bg-status-ditolak-bg text-status-ditolak',
    ];

    public const STATUS_DESCRIPTIONS = [
        'Draft' => 'Dokumen inovasi sedang disiapkan dan belum diajukan ke DJKI.',
        'Diajukan' => 'Permohonan perlindungan HKI telah dikirim dan sedang diperiksa.',
        'Terdaftar' => 'Permohonan HKI sudah tercatat resmi dalam masa perlindungan.',
        'Granted' => 'Sertifikat perlindungan HKI telah resmi diterbitkan.',
        'Ditolak' => 'Permohonan HKI tidak diterima pada tahap pemeriksaan.',
    ];

    protected const MONTHS_ID = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submission_date' => 'date',
        ];
    }

    /**
     * Filter records matching title, inventor, or registration number (case-insensitive across SQLite/MySQL/PostgreSQL).
     */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $needle = '%'.mb_strtolower($term).'%';

        return $query->where(function (Builder $subQuery) use ($needle): void {
            $subQuery->whereRaw('LOWER(title) LIKE ?', [$needle])
                ->orWhereRaw('LOWER(inventor) LIKE ?', [$needle])
                ->orWhereRaw("LOWER(COALESCE(registration_number, '')) LIKE ?", [$needle]);
        });
    }

    /**
     * Filter records by IP type.
     */
    public function scopeOfIpType(Builder $query, ?string $ipType): Builder
    {
        if (! $ipType || $ipType === 'Semua' || ! in_array($ipType, self::IP_TYPES, true)) {
            return $query;
        }

        return $query->where('ip_type', $ipType);
    }

    /**
     * Filter records by HKI status.
     */
    public function scopeOfStatus(Builder $query, ?string $status): Builder
    {
        if (! $status || $status === 'Semua' || ! in_array($status, self::STATUSES, true)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Resolve display URL for either an external URL or a local public asset path.
     */
    public function getImageUrlAttribute(): string
    {
        $path = trim((string) $this->image_path);

        if ($path === '') {
            return asset('images/hero_innovation_lab.jpg');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    /**
     * CSS classes for the current HKI status badge.
     */
    public function statusBadgeClasses(): string
    {
        return self::STATUS_STYLES[$this->status] ?? self::STATUS_STYLES['Draft'];
    }

    /**
     * Human-readable explanation of the current HKI status.
     */
    public function statusDescription(): string
    {
        return self::STATUS_DESCRIPTIONS[$this->status] ?? self::STATUS_DESCRIPTIONS['Draft'];
    }

    /**
     * Indonesian abbreviated date formatting (e.g. "14 Mar 2024").
     */
    public function formattedSubmissionDate(): string
    {
        if (! $this->submission_date) {
            return '—';
        }

        $day = $this->submission_date->format('d');
        $month = self::MONTHS_ID[(int) $this->submission_date->format('n')] ?? $this->submission_date->format('M');
        $year = $this->submission_date->format('Y');

        return "{$day} {$month} {$year}";
    }

    /**
     * Split summary into non-empty paragraphs for detail rendering.
     *
     * @return list<string>
     */
    public function summaryParagraphs(): array
    {
        $paragraphs = preg_split("/\r\n\r\n|\n\n|\r\r/", trim((string) $this->summary));

        return array_values(array_filter(
            array_map('trim', $paragraphs ?: []),
            fn (string $paragraph): bool => $paragraph !== '',
        ));
    }

    /**
     * Generate a unique URL-friendly slug from the given title.
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'inovasi';
        }

        $base = Str::limit($base, 200, '');
        $slug = $base;
        $counter = 2;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn (Builder $query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = Str::limit($base, 210, '').'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
