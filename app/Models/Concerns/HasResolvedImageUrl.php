<?php

namespace App\Models\Concerns;

trait HasResolvedImageUrl
{
    /**
     * Resolve stored image path or external URL into a browser-accessible URL.
     */
    public function getResolvedUrlAttribute(): ?string
    {
        if (! $this->image_url) {
            return null;
        }

        if (
            str_starts_with($this->image_url, 'http://') ||
            str_starts_with($this->image_url, 'https://') ||
            str_starts_with($this->image_url, '/')
        ) {
            return $this->image_url;
        }

        $relative = ltrim($this->image_url, '/');
        $url = asset('storage/' . $relative);
        $fullPath = storage_path('app/public/' . $relative);

        if (is_file($fullPath)) {
            $url .= '?v=' . filemtime($fullPath);
        }

        return $url;
    }
}
