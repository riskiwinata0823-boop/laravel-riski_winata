<div class="mb-3">
    <label class="form-label">Nama Produk</label>
    <input
        type="text"
        name="name"
        class="form-control"
        value="{{ old('name', $product->name ?? '') }}"
        required>

    @error('name')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>

    <textarea
        name="description"
        class="form-control"
        rows="3">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Harga</label>

    <input
        type="number"
        name="price"
        class="form-control"
        value="{{ old('price', $product->price ?? '') }}"
        required>

    @error('price')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Stok</label>

    <input
        type="number"
        name="stock"
        class="form-control"
        value="{{ old('stock', $product->stock ?? '') }}"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>

    <input
        type="text"
        name="category"
        class="form-control"
        value="{{ old('category', $product->category ?? '') }}"
        required>
</div>

<button class="btn btn-primary">
    Simpan
</button>

<a href="{{ route('products.index') }}"
   class="btn btn-secondary">
    Kembali
</a>