<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class God extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * Поля, доступные для массового заполнения.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'epithet',
        'description',
        'details',
        'symbols',
        'festival_date',
        'image',
    ];

    /**
     * Мутатор даты праздника: в БД хранится строка Y-m-d,
     * при чтении возвращается объект Carbon.
     */
    protected function festivalDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $value === null ? null : Carbon::parse($value),
            set: fn ($value) => $value === null ? null : Carbon::parse($value)->toDateString(),
        );
    }

    /**
     * Дополнительный аксессор: дата праздника на русском языке.
     */
    protected function festivalDateRu(): Attribute
    {
        return Attribute::get(
            fn () => $this->festival_date?->locale('ru')->translatedFormat('j F Y')
        );
    }

    /**
     * Публичный URL изображения из /storage.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->image ? Storage::disk('public')->url($this->image) : null
        );
    }
}
