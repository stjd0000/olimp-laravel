<?php

namespace App\Http\Controllers;

use App\Models\God;
use App\Support\ImageUploader;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GodController extends Controller
{
    /**
     * Список всех богов (действие index).
     */
    public function index(): View
    {
        $gods = God::query()->orderBy('name')->get();

        return view('gods.index', compact('gods'));
    }

    /**
     * Форма создания нового бога (действие create).
     */
    public function create(): View
    {
        return view('gods.create');
    }

    /**
     * Сохранение нового бога (действие store).
     */
    public function store(Request $request): RedirectResponse
    {
        try {
            $validated = $this->validateGod($request);

            // Если бог с таким именем был мягко удалён, возвращаем его из архива
            // и обновляем данные вместо создания дубликата.
            $archived = $this->findGodByName($validated['name'], true);

            $validated['image'] = $this->storeImage($request, $archived);
        } catch (ValidationException $exception) {
            return $this->validationRedirect($request, null, $exception);
        }

        if ($archived) {
            $archived->restore();
            $archived->update($validated);

            return redirect()
                ->route('gods.show', $archived)
                ->with('status', 'Бог «'.$archived->name.'» восстановлен из архива и обновлён.');
        }

        $god = God::query()->create($validated);

        return redirect()
            ->route('gods.show', $god)
            ->with('status', 'Бог «'.$god->name.'» добавлен в каталог.');
    }

    /**
     * Детальная страница бога (действие show).
     * Раньше подробности выводились в Modal, теперь — в отдельном Blade-шаблоне.
     */
    public function show(God $god): View
    {
        return view('gods.show', compact('god'));
    }

    /**
     * Форма редактирования (действие edit).
     */
    public function edit(God $god): View
    {
        return view('gods.edit', compact('god'));
    }

    /**
     * Обновление бога (действие update).
     */
    public function update(Request $request, God $god): RedirectResponse
    {
        try {
            $validated = $this->validateGod($request, $god);

            if ($request->hasFile('image')) {
                $validated['image'] = $this->storeImage($request, $god);
            }
        } catch (ValidationException $exception) {
            return $this->validationRedirect($request, $god, $exception);
        }

        $god->update($validated);

        return redirect()
            ->route('gods.show', $god)
            ->with('status', 'Изменения сохранены.');
    }

    /**
     * Мягкое удаление бога (действие destroy, Soft Deletes).
     */
    public function destroy(God $god): RedirectResponse
    {
        $name = $god->name;
        $god->delete();

        return redirect()
            ->route('gods.index')
            ->with('status', 'Бог «'.$name.'» перемещён в архив (soft delete).');
    }

    /**
     * Ищет бога по имени без учёта регистра, включая архивные записи.
     */
    private function findGodByName(string $name, bool $onlyTrashed = false, ?God $except = null): ?God
    {
        $query = $onlyTrashed ? God::onlyTrashed() : God::withTrashed();

        if ($except) {
            $query->whereKeyNot($except->getKey());
        }

        $needle = mb_strtolower($name, 'UTF-8');

        return $query->get()->first(
            fn (God $candidate) => mb_strtolower($candidate->name, 'UTF-8') === $needle
        );
    }

    /**
     * Возвращает пользователя на форму с ошибками валидации,
     * не полагаясь на заголовок Referer.
     */
    private function validationRedirect(Request $request, ?God $god, ValidationException $exception): RedirectResponse
    {
        $route = $god ? 'gods.edit' : 'gods.create';
        $parameters = $god ? [$god] : [];

        return redirect()
            ->route($route, $parameters)
            ->withErrors($exception->errors())
            ->withInput($request->except('image'));
    }

    /**
     * Общие правила валидации для создания и редактирования.
     *
     * @return array<string, mixed>
     */
    private function validateGod(Request $request, ?God $god = null): array
    {
        $this->normalizeInput($request);

        $namePattern = '/^[\p{Cyrillic}\p{Latin}]+(?:[ \'\-][\p{Cyrillic}\p{Latin}]+)*$/u';
        $symbolsPattern = '/^[\p{Cyrillic}\p{Latin}]+(?:[ ,\'\-]+[\p{Cyrillic}\p{Latin}]+)*$/u';

        $rules = [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:80',
                'regex:'.$namePattern,
                function (string $attribute, mixed $value, Closure $fail) use ($god): void {
                    $existing = $this->findGodByName($value, false, $god);

                    if ($existing && ! $existing->trashed()) {
                        $fail('Бог с таким именем уже есть в каталоге.');
                    }
                },
            ],
            'epithet' => [
                'required',
                'string',
                'min:3',
                'max:80',
                'regex:'.$namePattern,
            ],
            'description' => [
                'required',
                'string',
                'min:20',
                'max:500',
                'not_regex:/<[^>]*>/u',
                $this->requireLettersRule('Краткое описание должно содержать хотя бы одну букву.'),
            ],
            'details' => [
                'required',
                'string',
                'min:40',
                'max:3000',
                'not_regex:/<[^>]*>/u',
                $this->requireLettersRule('Подробное описание должно содержать хотя бы одну букву.'),
            ],
            'symbols' => [
                'nullable',
                'string',
                'max:255',
                'regex:'.$symbolsPattern,
            ],
            'festival_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:1900-01-01',
                'before_or_equal:today',
            ],
            'image' => $god
                ? ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096']
                : ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:4096'],
        ];

        $messages = [
            'name.required' => 'Укажите имя бога.',
            'name.regex' => 'Имя может содержать только буквы, пробел и дефис (без цифр и специальных символов).',
            'name.min' => 'Имя должно содержать минимум :min символа.',
            'name.max' => 'Имя не должно быть длиннее :max символов.',
            'epithet.required' => 'Укажите титул или звание бога.',
            'epithet.regex' => 'Титул может содержать только буквы, пробел и дефис (без цифр и специальных символов).',
            'epithet.min' => 'Титул должен содержать минимум :min символа.',
            'epithet.max' => 'Титул не должен быть длиннее :max символов.',
            'description.required' => 'Добавьте краткое описание для карточки.',
            'description.min' => 'Краткое описание должно содержать минимум :min символов.',
            'description.max' => 'Краткое описание не должно быть длиннее :max символов.',
            'description.not_regex' => 'Краткое описание не должно содержать HTML-теги.',
            'details.required' => 'Добавьте подробное описание.',
            'details.min' => 'Подробное описание должно содержать минимум :min символов.',
            'details.max' => 'Подробное описание не должно быть длиннее :max символов.',
            'details.not_regex' => 'Подробное описание не должно содержать HTML-теги.',
            'symbols.regex' => 'Символы могут содержать только буквы, запятые, пробелы и дефисы.',
            'symbols.max' => 'Строка символов не должна быть длиннее :max символов.',
            'festival_date.required' => 'Укажите дату главного праздника.',
            'festival_date.date_format' => 'Дата праздника должна быть в формате ГГГГ-ММ-ДД.',
            'festival_date.after_or_equal' => 'Дата праздника не может быть раньше 1900 года.',
            'festival_date.before_or_equal' => 'Дата праздника не может быть в будущем.',
            'image.required' => 'Загрузите изображение бога.',
            'image.image' => 'Файл должен быть изображением.',
            'image.mimes' => 'Поддерживаются форматы JPG, PNG и WebP.',
            'image.max' => 'Размер изображения не должен превышать 4 МБ.',
        ];

        $attributes = [
            'name' => 'имя',
            'epithet' => 'титул',
            'description' => 'краткое описание',
            'details' => 'подробное описание',
            'symbols' => 'символы',
            'festival_date' => 'дата праздника',
            'image' => 'изображение',
        ];

        return $request->validate($rules, $messages, $attributes);
    }

    /**
     * Приводит текстовые поля к аккуратному виду до валидации:
     * убирает лишние пробелы и нормализует регистр имени.
     */
    private function normalizeInput(Request $request): void
    {
        $normalized = [];

        foreach (['name', 'epithet', 'symbols', 'description', 'details'] as $field) {
            $value = $request->input($field);

            if (! is_string($value)) {
                continue;
            }

            $value = str_replace(["\r\n", "\r"], "\n", trim($value));

            if (in_array($field, ['name', 'epithet', 'symbols'], true)) {
                $value = preg_replace('/\s+/u', ' ', $value) ?? '';
            } else {
                $value = preg_replace('/[^\S\n]+/u', ' ', $value) ?? '';
                $value = preg_replace('/\n{3,}/u', "\n\n", $value) ?? '';
            }

            if ($field === 'name') {
                if (mb_strtoupper($value, 'UTF-8') === $value) {
                    $value = mb_convert_case($value, MB_CASE_TITLE, 'UTF-8');
                } else {
                    $value = mb_strtoupper(mb_substr($value, 0, 1, 'UTF-8'), 'UTF-8')
                        .mb_substr($value, 1, null, 'UTF-8');
                }
            }

            $normalized[$field] = ($field === 'symbols' && $value === '') ? null : $value;
        }

        if (is_string($request->input('festival_date'))) {
            $normalized['festival_date'] = trim($request->input('festival_date'));
        }

        $request->merge($normalized);
    }

    /**
     * Проверка, что текст содержит хотя бы одну букву.
     */
    private function requireLettersRule(string $message): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($message): void {
            if (! is_string($value) || ! preg_match('/\p{L}/u', $value)) {
                $fail($message);
            }
        };
    }

    /**
     * Сохраняет загруженное изображение и удаляет предыдущий файл.
     */
    private function storeImage(Request $request, ?God $god = null): ?string
    {
        if (! $request->hasFile('image')) {
            return $god?->image;
        }

        try {
            $newImage = ImageUploader::store($request->file('image'));
        } catch (\RuntimeException) {
            throw ValidationException::withMessages([
                'image' => 'Не удалось обработать изображение. Загрузите другой файл.',
            ]);
        }

        if ($god?->image) {
            Storage::disk('public')->delete($god->image);
        }

        return $newImage;
    }
}
