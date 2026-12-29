<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'title',
    'content',
    'published_at',
])]
class Announcement extends Model
{
    use HasFactory;

    protected const MONTHS_ID = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
        7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function formattedPublishedDate(): string
    {
        if (! $this->published_at) {
            return '-';
        }

        $day = $this->published_at->format('d');
        $month = self::MONTHS_ID[(int) $this->published_at->format('n')] ?? $this->published_at->format('M');
        $year = $this->published_at->format('Y');

        return "{$day} {$month} {$year}";
    }
}
