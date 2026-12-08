<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function user(){
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function region()
    {
        return $this->user->belongsTo(Region::class,'region_id','id');
    }

    public function raisedBy()
    {
        return $this->belongsTo(User::class, 'raised_by');
    }

    public function statusUpdates()
    {
        return $this->hasMany(IncidentComment::class, 'incident_id', 'id')
            ->orderBy('created_at');
    }

    public function uploadedFiles()
    {
        return $this->hasMany(IncidentImage::class, 'incident_id', 'id')
            ->orderBy('created_at');
    }

    /**
     * Resolve incident_image to a usable <img src>.
     * Supports: data URI, raw base64, full URL, or a relative public path.
     */
    public static function resolveImageSrc($value)
    {
        $value = is_string($value) ? trim($value) : '';
        if ($value === '') {
            return null;
        }
        if (str_starts_with($value, 'data:image')) {
            return $value;
        }
        if (preg_match('#^https?://#i', $value)) {
            return $value;
        }
        // Raw base64 (long, base64 charset only, no path separators/extension)
        $clean = preg_replace('/\s+/', '', $value);
        if (strlen($clean) > 200 && preg_match('#^[A-Za-z0-9+/]+={0,2}$#', $clean)) {
            $bin = base64_decode($clean, true);
            if ($bin !== false) {
                $mime = finfo_buffer(finfo_open(FILEINFO_MIME_TYPE), $bin) ?: 'image/jpeg';
                return 'data:' . $mime . ';base64,' . $clean;
            }
        }
        return asset(ltrim($value, '/'));
    }

    public function getImageSrcAttribute()
    {
        return self::resolveImageSrc($this->attributes['incident_image'] ?? null);
    }
}
