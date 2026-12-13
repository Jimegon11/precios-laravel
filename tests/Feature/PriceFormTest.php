<?php

namespace Tests\Feature;

use Tests\TestCase;

class PriceFormTest extends TestCase
{
    public function test_form_displays_discounted_price_in_both_currencies(): void
    {
        $this->get('/')->assertOk()->assertSee('Calcular');
        $this->post('/', ['price' => '80', 'from' => 'EUR', 'discount' => '25', 'rate' => '1.10'])
            ->assertOk()->assertSee('60,00 EUR')->assertSee('66,00 USD');
    }

    public function test_form_reports_invalid_rate_and_discount(): void
    {
        $this->from('/')->post('/', ['price' => '20', 'from' => 'USD', 'discount' => '110', 'rate' => '0'])
            ->assertRedirect('/')->assertSessionHasErrors(['discount', 'rate']);
    }
}
