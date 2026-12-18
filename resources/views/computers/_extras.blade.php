{{-- Cena: predvidena cena + dodatna popravila. Uporablja se na strani show in edit. --}}
<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-cash-coin"></i> Cena</div>
    <table class="table align-middle mb-0">
        <tbody>
            <tr>
                <td>
                    Zahtevano popravilo <span class="text-secondary small">(predvidena cena)</span>
                </td>
                <td class="text-end text-nowrap">
                    {{ $computer->estimated_price !== null ? number_format($computer->estimated_price, 2, ',', '.') . ' €' : '–' }}
                </td>
                <td></td>
            </tr>
            @foreach ($computer->extraRepairs as $extra)
                <tr>
                    <td><i class="bi bi-plus-circle text-brand"></i> {{ $extra->description }}</td>
                    <td class="text-end text-nowrap">{{ number_format($extra->price, 2, ',', '.') }} €</td>
                    <td class="text-end" style="width: 1%">
                        <form action="{{ route('extra-repairs.destroy', $extra) }}" method="POST"
                              onsubmit="return confirm('Odstranim to dodatno popravilo?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-link text-danger p-0" title="Odstrani"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
            <tr class="table-light fw-bold">
                <td>Skupaj</td>
                <td class="text-end text-nowrap fs-5">{{ number_format($computer->totalPrice(), 2, ',', '.') }} €</td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div class="card-body border-top">
        <h6><i class="bi bi-plus-lg"></i> Dodatno popravilo</h6>
        <form action="{{ route('extra-repairs.store', $computer) }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-7">
                <input type="text" name="description" placeholder="npr. Namestitev Windows 11 Pro"
                       class="form-control @error('description') is-invalid @enderror"
                       value="{{ old('description') }}">
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-3">
                <div class="input-group has-validation">
                    <input type="number" name="price" step="0.01" min="0" placeholder="0,00"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price') }}">
                    <span class="input-group-text">€</span>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-outline-brand"><i class="bi bi-plus-lg"></i> Dodaj</button>
            </div>
        </form>
    </div>
</div>
