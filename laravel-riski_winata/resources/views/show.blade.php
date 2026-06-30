<x-app-layout>

<div class="container mt-4">

<h2>Detail Produk</h2>

<table class="table">

<tr>
<td>Nama</td>
<td>{{ $product->name }}</td>
</tr>

<tr>
<td>Deskripsi</td>
<td>{{ $product->description }}</td>
</tr>

<tr>
<td>Harga</td>
<td>Rp {{ number_format($product->price) }}</td>
</tr>

<tr>
<td>Stok</td>
<td>{{ $product->stock }}</td>
</tr>

<tr>
<td>Kategori</td>
<td>{{ $product->category }}</td>
</tr>

</table>

<a
href="{{ route('products.index') }}"
class="btn btn-secondary">
Kembali
</a>

</div>

</x-app-layout>