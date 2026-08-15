<div class="mb-3">
    <label for="name" class="form-label">Nome</label>
    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $customer->name) }}"
        class="form-control @error('name') is-invalid @enderror"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input
        type="email"
        name="email"
        id="email"
        value="{{ old('email', $customer->email) }}"
        class="form-control @error('email') is-invalid @enderror"
        required
    >
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Telefone</label>
    <input
        type="text"
        name="phone"
        id="phone"
        value="{{ old('phone', $customer->phone) }}"
        class="form-control @error('phone') is-invalid @enderror"
        required
    >
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if ($customer->photo)
    <div class="mb-3">
        <div class="form-label">Foto atual</div>
        <img src="{{ asset('storage/'.$customer->photo) }}" alt="{{ $customer->name }}" class="customer-photo rounded">
    </div>
@endif

<div class="mb-4">
    <label for="photo" class="form-label">Foto</label>
    <input
        type="file"
        name="photo"
        id="photo"
        class="form-control @error('photo') is-invalid @enderror"
        accept="image/*"
        @if (! $customer->exists) required @endif
    >
    @error('photo')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
