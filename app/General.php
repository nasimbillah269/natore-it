<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class General extends Model
{
    /**
     * The site settings row, loaded once per request.
     * Views read it hundreds of times per page (name, logo, meta...),
     * so this avoids running the same query again and again.
     */
    public static function site()
    {
        return once(fn () => static::latest()->first());
    }
}