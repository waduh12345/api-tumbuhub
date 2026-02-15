<?php

namespace App\Models\Program;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Program extends Model implements HasMedia
{
    use HasSlug, InteractsWithMedia, LogsActivity;

    protected $fillable = [
        'program_category_id',
        'owner_id',
        'title',
        'sub_title',
        'slug',
        'description',
        'value',
        'value_description',
        'promotion',
        'benefit',
        'benefit_description',
        'guide_description',
        'parameter',
        'commission',
        'nominal',
        'status',
    ];

    protected $casts = [
        'commission' => 'float',
        'nominal' => 'integer',
        'status' => 'boolean',
    ];

    // Get the activity log options.
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logOnly(['*']);
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(['title', 'sub_title'])
            ->saveSlugsTo('slug')
            ->usingSuffixGenerator(
                fn (string $slug, int $iteration) => bin2hex(random_bytes(4))
            );
    }

    // Media convertions
    public function registerMediaConversions(?Media $media = null): void
    {
        if ($media?->mime_type === 'application/pdf') {
            // No conversions for PDF files
            return;
        }

        $this->addMediaConversion('avif')
            ->nonQueued()
            ->format('avif') // Specify AVIF format
            ->sharpen(10);
    }

    public function category()
    {
        return $this->belongsTo(ProgramCategory::class, 'program_category_id');
    }

    public function owner()
    {
        return $this->belongsTo(\App\Models\User::class, 'owner_id');
    }

    public function sales()
    {
        return $this->hasMany(ProgramSales::class, 'program_id');
    }

    public function registrations()
    {
        return $this->hasMany(ProgramRegistration::class, 'program_id');
    }

    public function visits(string $tag = 'visits')
    {
        return visits($this, $tag)->relation();
    }

    public function likes()
    {
        return $this->morphMany(\App\Models\User\UserLike::class, 'likeable');
    }

    public function views()
    {
        return $this->hasMany(ProgramView::class, 'program_id');
    }

    public function shares()
    {
        return $this->hasMany(ProgramShare::class, 'program_id');
    }

    public function programLearningCategories()
    {
        return $this->hasMany(ProgramLearningCategory::class, 'program_id');
    }

    public function programLearnings()
    {
        return $this->hasMany(ProgramLearning::class, 'program_id');
    }
}
