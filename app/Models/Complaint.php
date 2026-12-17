<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'bidang',
        'title',
        'body',
        'status',
        'response',
        'evidence_path',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'encrypted',
            'body' => 'encrypted',
            'response' => 'encrypted',
            'evidence_path' => 'encrypted',
        ];
    }

    public const BIDANG = [
        'Perencanaan',
        'Kepegawaian',
        'Keuangan',
        'Peternakan',
        'Perikanan',
        'Tanaman Pangan dan Hortikultura',
    ];

    public function user()
    {
        return $this->belongsTo(User::class)->withDefault([
            'name' => 'Anonim',
            'email' => null,
        ]);
    }

    /** Helper untuk menampilkan teks anonim yang konsisten. */
    public function getReporterLabelAttribute(): string
    {
        return 'Anonim';
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}