<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class PriceController extends Controller
{
    /** La tasa siempre indica cuántos dólares equivale un euro. */
    public function convertCurrency(float $amount, string $from, string $to, float $usdPerEur): float
    {
        $this->validateAmount($amount);

        if (! is_finite($usdPerEur) || $usdPerEur <= 0) {
            throw new InvalidArgumentException('El tipo de cambio debe ser positivo y finito.');
        }

        $converted = match ([strtoupper($from), strtoupper($to)]) {
            ['EUR', 'USD'] => $amount * $usdPerEur,
            ['USD', 'EUR'] => $amount / $usdPerEur,
            ['EUR', 'EUR'], ['USD', 'USD'] => $amount,
            default => throw new InvalidArgumentException('Solo se admiten EUR y USD.'),
        };

        if (! is_finite($converted)) {
            throw new InvalidArgumentException('Resultado fuera del rango admitido.');
        }

        return round($converted, 2, PHP_ROUND_HALF_UP);
    }

    /** Devuelve el precio final después de aplicar el descuento. */
    public function calculateDiscount(float $price, float $percentage): float
    {
        $this->validateAmount($price);

        if (! is_finite($percentage) || $percentage < 0 || $percentage > 100) {
            throw new InvalidArgumentException('El descuento debe estar entre 0 y 100.');
        }

        return round($price * ((100 - $percentage) / 100), 2, PHP_ROUND_HALF_UP);
    }

    private function validateAmount(float $amount): void
    {
        if (! is_finite($amount) || $amount < 0) {
            throw new InvalidArgumentException('El importe debe ser finito y no negativo.');
        }
    }

    public function calculate(Request $request): View
    {
        $data = $request->validate([
            'price' => 'required|numeric|decimal:0,2|between:0,999999999',
            'from' => 'required|in:EUR,USD',
            'rate' => 'required|numeric|decimal:0,6|between:0.000001,10000',
            'discount' => 'required|numeric|decimal:0,2|between:0,100',
        ], [
            'price.*' => 'Introduce un precio entre 0 y 999999999 con hasta dos decimales.',
            'from.*' => 'Elige euros o dólares.',
            'rate.*' => 'Introduce un cambio entre 0,000001 y 10000 con hasta seis decimales.',
            'discount.*' => 'El descuento debe estar entre 0 y 100 con hasta dos decimales.',
        ]);

        $from = $data['from'];
        $to = $from === 'EUR' ? 'USD' : 'EUR';
        $final = $this->calculateDiscount((float) $data['price'], (float) $data['discount']);
        $converted = $this->convertCurrency($final, $from, $to, (float) $data['rate']);

        return view('prices', compact('from', 'to', 'final', 'converted'));
    }
}
