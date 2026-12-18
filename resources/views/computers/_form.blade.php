<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-person"></i> Stranka</div>
    <div class="card-body">
        <select id="customer_id" name="customer_id"
                class="form-select @error('customer_id') is-invalid @enderror">
            <option value="">– Izberite stranko –</option>
            @foreach ($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id', $computer->customer_id) == $c->id)>
                    {{ $c->fullName() }}@if ($c->phone) – {{ $c->phone }}@endif
                </option>
            @endforeach
        </select>
        @error('customer_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">
            Nova stranka? <a href="{{ route('customers.create') }}"><i class="bi bi-person-plus"></i> Najprej jo dodajte.</a>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-laptop"></i> Naprava</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label for="brand" class="form-label">Znamka *</label>
            <input type="text" id="brand" name="brand" placeholder="npr. Lenovo"
                   class="form-control @error('brand') is-invalid @enderror"
                   value="{{ old('brand', $computer->brand) }}">
            @error('brand')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="model" class="form-label">Model</label>
            <input type="text" id="model" name="model" placeholder="npr. ThinkPad T14"
                   class="form-control @error('model') is-invalid @enderror"
                   value="{{ old('model', $computer->model) }}">
            @error('model')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="serial_number" class="form-label">Serijska številka</label>
            <input type="text" id="serial_number" name="serial_number"
                   class="form-control @error('serial_number') is-invalid @enderror"
                   value="{{ old('serial_number', $computer->serial_number) }}">
            @error('serial_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <label for="accessories" class="form-label">Priložena oprema</label>
            <input type="text" id="accessories" name="accessories" placeholder="npr. polnilec, torba, miška"
                   class="form-control @error('accessories') is-invalid @enderror"
                   value="{{ old('accessories', $computer->accessories) }}">
            @error('accessories')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-wrench-adjustable"></i> Popravilo</div>
    <div class="card-body row g-3">
        <div class="col-12">
            <label for="problem" class="form-label">Kaj je treba narediti *</label>
            <textarea id="problem" name="problem" rows="3"
                      placeholder="Opis okvare oziroma želje stranke"
                      class="form-control @error('problem') is-invalid @enderror">{{ old('problem', $computer->problem) }}</textarea>
            @error('problem')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <label for="work_done" class="form-label">Opravljeno delo</label>
            <textarea id="work_done" name="work_done" rows="3"
                      class="form-control @error('work_done') is-invalid @enderror">{{ old('work_done', $computer->work_done) }}</textarea>
            @error('work_done')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="estimated_price" class="form-label">Predvidena cena zahtevanega popravila</label>
            <div class="input-group has-validation">
                <input type="number" id="estimated_price" name="estimated_price" step="0.01" min="0"
                       class="form-control @error('estimated_price') is-invalid @enderror"
                       value="{{ old('estimated_price', $computer->estimated_price) }}">
                <span class="input-group-text">€</span>
                @error('estimated_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-event"></i> Datumi</div>
    <div class="card-body row g-3">
        <div class="col-md-4">
            <label for="received_at" class="form-label"><i class="bi bi-box-arrow-in-down"></i> Prejet *</label>
            <input type="datetime-local" id="received_at" name="received_at"
                   class="form-control @error('received_at') is-invalid @enderror"
                   value="{{ old('received_at', $computer->received_at?->format('Y-m-d\TH:i')) }}">
            @error('received_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="completed_at" class="form-label"><i class="bi bi-check2-circle"></i> Dokončan</label>
            <input type="datetime-local" id="completed_at" name="completed_at"
                   class="form-control @error('completed_at') is-invalid @enderror"
                   value="{{ old('completed_at', $computer->completed_at?->format('Y-m-d\TH:i')) }}">
            @error('completed_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="picked_up_at" class="form-label"><i class="bi bi-bag-check"></i> Prevzet</label>
            <input type="datetime-local" id="picked_up_at" name="picked_up_at"
                   class="form-control @error('picked_up_at') is-invalid @enderror"
                   value="{{ old('picked_up_at', $computer->picked_up_at?->format('Y-m-d\TH:i')) }}">
            @error('picked_up_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
