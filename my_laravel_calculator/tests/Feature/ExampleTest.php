<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_calculatrice_displays_sum(): void
    {
        $this->get('/calculatooor')
            ->assertOk()
            ->assertSee(' result here is : 25');
    }
}




