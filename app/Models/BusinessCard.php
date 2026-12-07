<?php

namespace App\Models;

use App\Enums\CardStatus;
use App\Enums\QrTarget;
use Database\Factories\BusinessCardFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BusinessCard extends Model
{
    /** @use HasFactory<BusinessCardFactory> */
    use HasFactory;

    use Prunable;

    public const DEFAULT_ACCENT = '#2563eb';

    protected $fillable = [
        'company_name', 'first_name', 'last_name', 'logo_path', 'tagline', 'vat_number', 'company_number',
        'address', 'phone_number', 'email', 'website', 'social_media_links',
        'accent_color', 'slug', 'status', 'qr_target', 'consent', 'consent_at', 'marketing_consent', 'marketing_consent_at'];

    protected function casts(): array
    {
        return [
            'status' => CardStatus::class,
            'qr_target' => QrTarget::class,
            'social_media_links' => 'array',
            'consent' => 'boolean',
            'marketing_consent' => 'boolean',
        ];
    }

    protected static function booted()
    {
        static::creating(function ($businessCard) {
            $businessCard->slug = static::createUniqueSlug($businessCard->display_name);

            if ($businessCard->consent) {
                $businessCard->consent_at = now();
            }
            if ($businessCard->marketing_consent) {
                $businessCard->marketing_consent_at = now();
            }
        });

        static::updating(function ($businessCard) {
            if ($businessCard->isDirty(['company_name', 'first_name', 'last_name'])) {
                $businessCard->slug = static::createUniqueSlug($businessCard->display_name, $businessCard->id);
            }
        });

        static::deleting(function ($businessCard) {
            if ($businessCard->logo_path) {
                Storage::disk('public')->delete($businessCard->logo_path);
            }
            File::deleteDirectory(public_path('c/'.$businessCard->slug));
        });
    }

    protected static function createUniqueSlug($companyName, $ignoreId = null): string
    {
        $reserved = config('cards.reserved', []);
        $slug = Str::slug($companyName) ?: 'carte';
        $original = $slug;
        $count = 1;
        while (in_array($slug, $reserved, true) || BusinessCard::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $original.'-'.$count++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Public URL of the published (static) card, with a trailing slash:
     * the page's relative links (contact.vcf) depend on it.
     */
    public function publicUrl(): string
    {
        // url() strips the trailing slash, so it is appended afterwards.
        return url('/c/'.$this->slug).'/';
    }

    public function prunable()
    {
        return static::where('status', CardStatus::Pending)->where('created_at', '<', now()->subDays(30));
    }

    protected function pruning()
    {
        if ($this->logo_path) {
            Storage::disk('public')->delete($this->logo_path);
        }
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->company_name ?: trim($this->first_name.' '.$this->last_name);
    }
}
