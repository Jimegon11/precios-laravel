<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Controllers\PriceController;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PriceControllerTest extends TestCase
{
    private PriceController $controller;

    protected function setUp(): void
    {
        parent::setUp();
        $this->controller = new PriceController;
    }

    public static function conversions(): array
    {
        return [
            'euros a dólares' => [100, 'EUR', 'USD', 1.10, 110.0],
            'dólares a euros' => [110, 'USD', 'EUR', 1.10, 100.0],
            'otra tasa' => [80, 'EUR', 'USD', 1.25, 100.0],
            'redondeo de división' => [10, 'USD', 'EUR', 1.20, 8.33],
            'medio céntimo hacia arriba' => [1, 'EUR', 'USD', 1.125, 1.13],
            'misma moneda' => [15.99, 'USD', 'USD', 1.10, 15.99],
            'minúsculas' => [5, 'eur', 'usd', 1.20, 6.0],
            'importe cero' => [0, 'USD', 'EUR', 1.15, 0.0],
        ];
    }

    #[DataProvider('conversions')]
    public function test_convert_currency(float $amount, string $from, string $to, float $rate, float $expected): void
    {
        $this->assertSame($expected, $this->controller->convertCurrency($amount, $from, $to, $rate));
    }

    public static function discounts(): array
    {
        return [
            'descuento habitual' => [80, 25, 60.0],
            'sin descuento' => [19.99, 0, 19.99],
            'descuento completo' => [120, 100, 0.0],
            'porcentaje fraccionario' => [40, 12.5, 35.0],
            'redondeo del precio final' => [19.99, 50, 10.0],
            'precio cero' => [0, 30, 0.0],
        ];
    }

    #[DataProvider('discounts')]
    public function test_calculate_discount(float $price, float $percentage, float $expected): void
    {
        $this->assertSame($expected, $this->controller->calculateDiscount($price, $percentage));
    }

    public static function invalidConversions(): array
    {
        return [
            'importe negativo' => [-1, 'EUR', 'USD', 1.10],
            'origen desconocido' => [10, 'GBP', 'USD', 1.10],
            'destino desconocido' => [10, 'EUR', 'JPY', 1.10],
            'tasa cero' => [10, 'USD', 'EUR', 0],
            'tasa negativa' => [10, 'EUR', 'USD', -1],
            'tasa infinita' => [10, 'EUR', 'USD', INF],
        ];
    }

    #[DataProvider('invalidConversions')]
    public function test_rejects_invalid_conversions(float $amount, string $from, string $to, float $rate): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->controller->convertCurrency($amount, $from, $to, $rate);
    }

    public static function invalidDiscounts(): array
    {
        return [
            'precio negativo' => [-1, 25],
            'porcentaje negativo' => [100, -0.01],
            'porcentaje excesivo' => [100, 100.01],
            'porcentaje indefinido' => [100, NAN],
        ];
    }

    #[DataProvider('invalidDiscounts')]
    public function test_rejects_invalid_discounts(float $price, float $percentage): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->controller->calculateDiscount($price, $percentage);
    }
}
