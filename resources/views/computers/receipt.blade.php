<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Prevzemni list {{ $computer->number() }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { max-width: 800px; margin: 2rem auto; }
        .brand { font-family: 'Montserrat', sans-serif; }
        .brand-name { font-weight: 800; font-size: 1.6rem; letter-spacing: 0.06em; color: #1b2133; line-height: 1; }
        .brand-tagline { color: #2f86ba; font-weight: 600; }
        .brand-chip { width: 3rem; height: 3rem; border: 2px solid #4fa9dc; border-radius: 0.4rem; color: #2f86ba; font-size: 1.5rem; }
        .header-line { border-bottom: 3px solid #4fa9dc !important; }
        .signature { border-top: 1px solid #000; padding-top: 0.3rem; margin-top: 3rem; }
        @media print { .no-print { display: none; } body { margin: 0 auto; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print mb-3">
        <button onclick="window.print()" class="btn btn-secondary"><i class="bi bi-printer"></i> Natisni</button>
        <a href="{{ route('computers.show', $computer) }}" class="btn btn-link">Nazaj</a>
    </div>

    <div class="d-flex justify-content-between align-items-start border-bottom header-line pb-3 mb-4">
        <div class="brand d-flex align-items-center gap-3">
            <span class="brand-chip d-flex align-items-center justify-content-center"><i class="bi bi-cpu"></i></span>
            <div>
                <div class="brand-name">KROF IT</div>
                <div class="brand-tagline">Računalniške storitve</div>
                <div class="small text-secondary">Matej Krof s.p.</div>
            </div>
        </div>
        <div class="text-end">
            <div class="text-secondary">Prevzemni list</div>
            <div class="fs-4 fw-bold">{{ $computer->number() }}</div>
            <div>{{ $computer->received_at->format('d. m. Y H:i') }}</div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <h6 class="text-secondary">Stranka</h6>
            <div class="fw-semibold">{{ $computer->customer?->fullName() }}</div>
            @if ($computer->customer?->isCompany())
                <div>Davčna št.: {{ $computer->customer->tax_number ?? '–' }}</div>
                <div>Kontakt: {{ $computer->customer->contactName() ?: '–' }}</div>
            @endif
            <div>{{ $computer->customer?->phone }}</div>
            <div>{{ $computer->customer?->email }}</div>
        </div>
        <div class="col-6">
            <h6 class="text-secondary">Naprava</h6>
            <div class="fw-semibold">{{ $computer->name() }}</div>
            <div>Serijska št.: {{ $computer->serial_number ?? '–' }}</div>
            <div>Priložena oprema: {{ $computer->accessories ?? '–' }}</div>
        </div>
    </div>

    <h6 class="text-secondary">Opis okvare / naročilo</h6>
    <p class="border rounded p-3" style="white-space: pre-line">{{ $computer->problem }}</p>

    @if ($computer->work_done)
        <h6 class="text-secondary">Opravljeno delo</h6>
        <p class="border rounded p-3" style="white-space: pre-line">{{ $computer->work_done }}</p>
    @endif

    <table class="table table-sm">
        <tr>
            <td>Zahtevano popravilo (predvidena cena)</td>
            <td class="text-end">{{ $computer->estimated_price !== null ? number_format($computer->estimated_price, 2, ',', '.') . ' €' : 'po dogovoru' }}</td>
        </tr>
        @foreach ($computer->extraRepairs as $extra)
            <tr>
                <td>{{ $extra->description }}</td>
                <td class="text-end">{{ number_format($extra->price, 2, ',', '.') }} €</td>
            </tr>
        @endforeach
        <tr class="fw-bold fs-5">
            <td>Skupaj</td>
            <td class="text-end">{{ number_format($computer->totalPrice(), 2, ',', '.') }} €</td>
        </tr>
    </table>

    <p class="small text-secondary">
        Napravo prevzamete ob predložitvi tega lista. Servis ne odgovarja za podatke na napravi –
        priporočamo, da pred oddajo naredite varnostno kopijo.
    </p>

    <div class="row">
        <div class="col-6"><div class="signature">Podpis stranke</div></div>
        <div class="col-6"><div class="signature">Podpis serviserja</div></div>
    </div>
</body>
</html>
