<x-app-layout>

<x-slot name="header">
Tambah Produk
</x-slot>

<div class="p-6">

<form action="{{ route('products.store') }}" method="POST">

@csrf

<input type="text" name="name" placeholder="Nama"><br><br>

<input type="text" name="description" placeholder="Deskripsi"><br><br>

<input type="number" name="price" placeholder="Harga"><br><br>

<input type="number" name="stock" placeholder="Stok"><br><br>

<input type="text" name="category" placeholder="Kategori"><br><br>

<button type="submit">

Simpan

</button>

</form>

</div>

</x-app-layout>