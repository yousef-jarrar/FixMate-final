<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PortfolioImage extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'project_id',
        'image',
        'image_public_id',
        'is_active',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(PortfolioProject::class, 'project_id');
    }

    public function displayUrl(): ?string
    {
        if ($this->hasCloudinaryImage()) {
            return route('vendor.portfolio.image', $this);
        }

        if (str_starts_with($this->image, 'demo/portfolio/')) {
            $asset = 'assets/demo/portfolio/'.basename($this->image);

            return is_file(public_path($asset)) ? asset($asset) : null;
        }

        return Storage::disk('public')->exists($this->image)
            ? route('vendor.portfolio.image', $this)
            : null;
    }

    public function hasCloudinaryImage(): bool
    {
        return filled($this->image_public_id);
    }
}
