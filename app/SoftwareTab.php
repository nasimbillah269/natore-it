<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SoftwareTab extends Model
{
    protected $fillable = ['title', 'icon', 'image', 'gallery', 'address_text', 'description', 'button_text', 'details_url', 'ask_phone', 'sort_order', 'status'];

    protected $casts = ['ask_phone' => 'boolean', 'status' => 'boolean', 'gallery' => 'array'];

    /** Active tabs in display order. */
    public static function active()
    {
        return static::where('status', true)->orderBy('sort_order')->orderBy('id')->get();
    }

    /** Full link for the button: "/crm-software" becomes a site URL, full links stay as they are. */
    public function link()
    {
        if (!$this->details_url) return null;
        return Str::startsWith($this->details_url, ['http://', 'https://']) ? $this->details_url : url($this->details_url);
    }

    public function imageUrl()
    {
        return $this->image ? asset($this->image) : null;
    }

    /** All slide image URLs: main image first, then the gallery images. */
    public function slides()
    {
        return array_map('asset', $this->slidePaths());
    }

    /** Same images as slides(), as paths relative to /public (for \App\Support\Img). */
    public function slidePaths()
    {
        $paths = array_merge($this->image ? [$this->image] : [], (array) ($this->gallery ?: []));
        return array_values(array_filter($paths));
    }

    /** FontAwesome class, accepting "fa-users" or "users". */
    public function iconClass()
    {
        $i = trim((string) $this->icon) ?: 'fa-cogs';
        return Str::startsWith($i, 'fa-') ? $i : 'fa-' . $i;
    }
}