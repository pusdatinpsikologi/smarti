<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mews\Purifier\Casts\CleanHtml;
use Parables\Cuid\GeneratesCuid;

class Question extends Model
{
    use HasFactory, GeneratesCuid, SoftDeletes;

    public static function cuidColumn(): string
    {
        return 'app_id';
    }

    protected $fillable = ['description', 'level', 'attachment', 'choices', 'code', 'section', 'settings', 'type', 'is_use_category', 'option_type', 'category_type'];

    protected function level(): Attribute
    {
        return Attribute::make(get: fn($value) => $value ? ucfirst($value) : '-');
    }

    // accessor
    protected function description(): Attribute
    {
        return Attribute::make(get: fn(string $value) => $value === '' ? 'Tidak Tersedia' : $value);
    }

    protected function casts(): array
    {
        return [
            'choices' => 'array',
            'settings' => 'array',
            'description' => CleanHtml::class,
        ];
    }

    public function getChoicesAttribute()
    {
        $choices = $this->attributes['choices'] ?? null;

        if (is_string($choices)) {
            $choices = json_decode($choices, true);
        }

        $items =
            isset($choices['items']) && is_array($choices['items'])
            ? array_map(function ($item) {
                return (object) $item;
            }, $choices['items'])
            : [];

        return (object) [
            'items' => $items,
            'answer' => $choices['answer'] ?? null,
            'item_group' => $choices['item_group'] ?? null,
        ];
    }

    public function getSettingsAttribute()
    {
        $settings = $this->attributes['settings'] ?? null;

        if (is_string($settings)) {
            $settings = json_decode($settings, true);
        }

        if ($this->attributes['type'] === 'Skala Likert') {
            return (object) [
                'level' => $settings[0]['level'] ?? null,
                'level_description' => array_map(function ($item) {
                    return (object)[
                        'name' => $item['name'],
                    ];
                }, $settings[0]['level_description'] ?? []),
                'minimum_scale' => $settings[0]['minimum_scale'] ?? null,
                'maximum_scale' => $settings[0]['maximum_scale'] ?? null,
                'scale_on_row' => $settings[0]['scale_on_row'] ?? null,
                'scale_on_table' => $settings[0]['scale_on_table'] ?? null,
                'scale_description' => array_map(function ($item) use ($settings) {
                    if ($settings[0]['level'] === '2') {
                        return array_map(function ($name) {
                            return (object) $name;
                        }, $item);
                    }
                    return (object) $item;
                }, $settings[0]['scale_description'] ?? []),
            ];
        }

        if ($this->attributes['type'] === 'Most-Least') {
            return (object) [
                'most' => $settings[0]['most'] ?? null,
                'least' => $settings[0]['least'] ?? null,
            ];
        }
    }

    public function questionCategories(): BelongsTo
    {
        return $this->belongsTo(QuestionCategory::class, 'question_category_id');
    }

    public function literatures(): BelongsTo
    {
        return $this->belongsTo(Literature::class, 'literature_id');
    }

    public function measuringInstruments(): BelongsToMany
    {
        return $this->belongsToMany(MeasuringInstrument::class, 'measuring_instrument_questions')
            ->using(MeasuringInstrumentQuestion::class)
            ->withTimestamps();
    }
}
