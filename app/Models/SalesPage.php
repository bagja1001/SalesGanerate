<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesPage extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'user_id',
        'product_name',
        'description',
        'features',
        'target_audience',
        'price',
        'usp',
        'tone',
        'generated_html',
    ];

    // Relasi: SalesPage milik satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Helper: ambil ringkasan teks dari HTML (untuk preview di dashboard)
    public function getExcerptAttribute(): string
    {
        $text = strip_tags($this->generated_html);
        return str()->limit(trim($text), 120);
    }

    // Helper: badge warna untuk tone
    public function getToneBadgeAttribute(): array
    {
        return match($this->tone) {
            'professional' => ['label' => 'Profesional', 'color' => '#3b82f6'],
            'casual'       => ['label' => 'Kasual',      'color' => '#10b981'],
            'luxury'       => ['label' => 'Mewah',       'color' => '#8b5cf6'],
            'energetic'    => ['label' => 'Energetik',   'color' => '#f59e0b'],
            'minimalist'   => ['label' => 'Minimalis',   'color' => '#6b7280'],
            default        => ['label' => 'Lainnya',     'color' => '#6b7280'],
        };
    }
}
