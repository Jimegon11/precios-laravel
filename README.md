# Calculadora de precios

Proyecto de Laravel 13 con dos operaciones en [PriceController](app/Http/Controllers/PriceController.php) y pruebas unitarias en [PriceControllerTest](tests/Unit/PriceControllerTest.php).

## Ejecutar las pruebas

Con PHP 8.3 o superior y Composer, ejecuta desde la raíz del proyecto:

```sh
composer setup
php artisan test tests/Unit/PriceControllerTest.php
```

Los 24 casos unitarios instancian el controlador directamente con PHPUnit. Comprueban ambos sentidos de conversión, distintas tasas, redondeos, descuentos fraccionarios, valores límite y entradas no válidas. No requieren conexión a servicios externos ni una base de datos.

Para incluir también las dos pruebas del formulario, ejecuta `php artisan test`.

## Operaciones

| Llamada | Resultado |
| --- | --- |
| `convertCurrency(100, 'EUR', 'USD', 1.10)` | 110,00 USD |
| `convertCurrency(110, 'USD', 'EUR', 1.10)` | 100,00 EUR |
| `calculateDiscount(80, 25)` | 60,00 en la moneda original |

La tasa expresa dólares por euro. El controlador multiplica al pasar de EUR a USD y divide en sentido inverso. La tasa debe ser positiva. El porcentaje de descuento se admite entre 0 y 100, ambos incluidos. Los importes deben ser no negativos y cada operación redondea su resultado a dos decimales.

## Formulario de ejemplo

Ejecuta `php artisan serve` y abre [la calculadora](http://127.0.0.1:8000). Primero se aplica el descuento y luego se convierte el precio final. El cambio inicial de 1,10 USD por euro es un ejemplo editable.

