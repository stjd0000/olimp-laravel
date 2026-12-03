<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Корневой адрес перенаправляет на каталог богов.
     */
    public function test_home_page_redirects_to_gods_index(): void
    {
        $this->get('/')->assertRedirect(route('gods.index'));
    }
}
