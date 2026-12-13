<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora de precios</title>
    <style>
        * {box-sizing:border-box}
        body {margin:0;background:#f3f4ed;color:#153a34;font:16px/1.5 system-ui,sans-serif}
        main {max-width:560px;margin:6vh auto;padding:20px}
        h1 {font-size:clamp(28px,6vw,40px);letter-spacing:-.05em;line-height:1.15;margin:12px 0}
        p {margin:0 0 24px;color:#526960}
        form {padding:clamp(18px,4vw,32px);background:white;border:1px solid #dce5df;border-radius:22px}
        .row {display:grid;grid-template-columns:2fr 1fr;gap:14px}
        label {display:block;font-weight:600;margin-bottom:18px}
        input,select,button {border:1px solid #c8d6cf;border-radius:10px;font:inherit;width:100%;padding:13px;margin-top:6px;color:inherit;background:white}
        input {font-weight:400}
        button {background:#15584c;color:white;font-weight:700;cursor:pointer}
        button:hover {background:#0e443b}
        section {background:#153a34;color:#fff;padding:22px 28px;border-radius:20px;margin-top:16px;overflow-wrap:anywhere}
        strong {display:block;font-size:30px;color:#dcff91}
        [role=alert] {color:#9e2f24;margin-bottom:12px}
        small {font-weight:700;letter-spacing:.14em;color:#356952}
    </style>
</head>
<body>
<main>
    <small>EUR ⇄ USD</small>
    <h1>Calculadora de precios</h1>
    <p>Aplica el descuento y convierte el precio final. El cambio inicial es un ejemplo y puedes editarlo.</p>
    @php
        $value = function ($key, $default) {
            $input = old($key, request($key, $default));
            return is_scalar($input) ? $input : $default;
        };
    @endphp
    <form method="post" action="{{ route('prices.calculate') }}">
        @csrf
        @foreach($errors->all() as $error)
            <div role="alert">{{ $error }}</div>
        @endforeach
        <div class="row">
            <label>Precio original
                <input type="number" name="price" min="0" max="999999999" step="0.01" value="{{ $value('price', '80') }}" required>
            </label>
            <label>Moneda
                <select name="from">
                    @foreach(['EUR', 'USD'] as $currency)
                        <option @selected($value('from', 'EUR') === $currency)>{{ $currency }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <label>Descuento (%)
            <input type="number" name="discount" min="0" max="100" step="0.01" value="{{ $value('discount', '25') }}" required>
        </label>
        <label>Dólares por cada euro
            <input type="number" name="rate" min="0.000001" max="10000" step="0.000001" value="{{ $value('rate', '1.10') }}" required>
        </label>
        <button>Calcular precio final</button>
    </form>
    @isset($final)
        <section aria-label="Resultado">
            Precio con descuento
            <strong>{{ number_format($final, 2, ',', '.') }} {{ $from }}</strong>
            Equivale a {{ number_format($converted, 2, ',', '.') }} {{ $to }}
        </section>
    @endisset
</main>
</body>
</html>
