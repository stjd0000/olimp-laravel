<?php

namespace Tests\Feature;

use App\Models\God;
use Database\Seeders\GodSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GodTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(GodSeeder::class);
    }

    public function test_index_shows_seeded_gods(): void
    {
        $this->get(route('gods.index'))
            ->assertOk()
            ->assertSee('Зевс')
            ->assertSee('Аполлон');
    }

    public function test_show_page_displays_god_details(): void
    {
        $god = God::query()->where('name', 'Зевс')->firstOrFail();

        $this->get(route('gods.show', $god))
            ->assertOk()
            ->assertSee('Гром, молния')
            ->assertSee('23 июля 2026');
    }

    public function test_god_can_be_created(): void
    {
        $this->post(route('gods.store'), $this->validPayload('Гера'))
            ->assertRedirect();

        $this->assertDatabaseHas('gods', ['name' => 'Гера']);
        $this->assertCount(1, Storage::disk('public')->files('gods'));
    }

    public function test_name_with_digits_is_rejected(): void
    {
        $this->from(route('gods.create'))
            ->post(route('gods.store'), $this->validPayload('Зевс123'))
            ->assertRedirect(route('gods.create'))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('gods', ['name' => 'Зевс123']);
    }

    public function test_duplicate_name_is_rejected_case_insensitively(): void
    {
        $this->from(route('gods.create'))
            ->post(route('gods.store'), $this->validPayload('зевс'))
            ->assertRedirect(route('gods.create'))
            ->assertSessionHasErrors('name');

        $this->assertSame(5, God::query()->count());
    }

    public function test_html_in_description_is_rejected(): void
    {
        $this->from(route('gods.create'))
            ->post(route('gods.store'), $this->validPayload('Гера', [
                'description' => '<b>Краткое описание с HTML-тегом для проверки валидации.</b>',
            ]))
            ->assertRedirect(route('gods.create'))
            ->assertSessionHasErrors('description');
    }

    public function test_future_festival_date_is_rejected(): void
    {
        $this->from(route('gods.create'))
            ->post(route('gods.store'), $this->validPayload('Гера', [
                'festival_date' => now()->addYear()->toDateString(),
            ]))
            ->assertRedirect(route('gods.create'))
            ->assertSessionHasErrors('festival_date');
    }

    public function test_soft_deleted_god_is_restored_on_recreate(): void
    {
        $zeus = God::query()->where('name', 'Зевс')->firstOrFail();
        $zeus->delete();

        $this->assertSoftDeleted($zeus);

        $this->post(route('gods.store'), $this->validPayload('зевс'))
            ->assertRedirect(route('gods.show', $zeus));

        $this->assertSame(5, God::withTrashed()->count());
        $this->assertNotSoftDeleted($zeus->fresh());
    }

    public function test_god_can_be_soft_deleted(): void
    {
        $god = God::query()->where('name', 'Аид')->firstOrFail();

        $this->delete(route('gods.destroy', $god))
            ->assertRedirect(route('gods.index'));

        $this->assertSoftDeleted($god);
    }

    public function test_god_can_be_updated(): void
    {
        $god = God::query()->where('name', 'Афина')->firstOrFail();

        $this->put(route('gods.update', $god), $this->validPayload('Афина Паллада', [
            'symbols' => 'Сова, эгида, копьё',
        ]))->assertRedirect(route('gods.show', $god));

        $this->assertDatabaseHas('gods', [
            'id' => $god->id,
            'name' => 'Афина Паллада',
        ]);
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function validPayload(string $name, array $overrides = []): array
    {
        return array_merge([
            'name' => $name,
            'epithet' => 'Бог проверки',
            'description' => 'Краткое описание тестового объекта для проверки CRUD операций.',
            'details' => 'Подробное описание тестового объекта. Оно достаточно длинное, чтобы пройти серверную валидацию Laravel.',
            'symbols' => 'Тестовый символ',
            'festival_date' => '2026-09-09',
            'image' => UploadedFile::fake()->image('god.jpg', 1200, 800),
        ], $overrides);
    }
}
