<div class="card mb-3">
    <div class="card-body row g-3">
        <div class="col-12">
            <h6 class="mb-0"><i class="bi bi-building"></i> Podjetje</h6>
            <div class="form-text mt-0">Izpolnite samo, če je stranka podjetje. Spodaj vpišite kontaktno osebo.</div>
        </div>
        <div class="col-md-8">
            <label for="company" class="form-label">Ime podjetja</label>
            <input type="text" id="company" name="company" placeholder="npr. Arhitektura Kos d.o.o."
                   class="form-control @error('company') is-invalid @enderror"
                   value="{{ old('company', $customer->company) }}">
            @error('company')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="tax_number" class="form-label">Davčna številka</label>
            <input type="text" id="tax_number" name="tax_number" placeholder="SI12345678"
                   class="form-control @error('tax_number') is-invalid @enderror"
                   value="{{ old('tax_number', $customer->tax_number) }}">
            @error('tax_number')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12 mt-4">
            <h6 class="mb-0"><i class="bi bi-person"></i> Oseba</h6>
            <div class="form-text mt-0">Za fizično osebo obvezno, za podjetje kontaktna oseba (neobvezno).</div>
        </div>
        <div class="col-md-6">
            <label for="first_name" class="form-label">Ime</label>
            <input type="text" id="first_name" name="first_name"
                   class="form-control @error('first_name') is-invalid @enderror"
                   value="{{ old('first_name', $customer->first_name) }}">
            @error('first_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="last_name" class="form-label">Priimek</label>
            <input type="text" id="last_name" name="last_name"
                   class="form-control @error('last_name') is-invalid @enderror"
                   value="{{ old('last_name', $customer->last_name) }}">
            @error('last_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="phone" class="form-label"><i class="bi bi-telephone"></i> Telefon</label>
            <input type="tel" id="phone" name="phone" placeholder="041 123 456"
                   class="form-control @error('phone') is-invalid @enderror"
                   value="{{ old('phone', $customer->phone) }}">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label"><i class="bi bi-envelope"></i> E-pošta</label>
            <input type="email" id="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $customer->email) }}">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-12">
            <label for="note" class="form-label">Opomba</label>
            <textarea id="note" name="note" rows="3"
                      class="form-control @error('note') is-invalid @enderror">{{ old('note', $customer->note) }}</textarea>
            @error('note')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
