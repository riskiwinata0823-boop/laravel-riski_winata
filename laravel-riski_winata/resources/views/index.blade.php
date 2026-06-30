<x-app-layout>

<div class="container mt-4">

<h2>Data Produk</h2>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<div class="mb-3">

<a
href="{{ route('products.create') }}"
class="btn btn-primary">

Tambah Produk

</a>

</div>

<form method="GET">

<div class="row mb-3">

<div class="col">

<input
type="text"
name="search"
class="form-control"
placeholder="Cari Produk..."
value="{{ request('search') }}">

</div>

<div class="col">

<input
type="text"
name="category"
class="form-control"
placeholder="Kategori"
value="{{ request('category') }}">

</div>

<div class="col">

<button class="btn btn-success">

Cari

</button>

</div>

</div>

</form>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>

<th>Nama</th>

<th>Harga</th>

<th>Stok</th>

<th>Kategori</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

@forelse($products as $product)

<tr>

<td>{{ $product->id }}</td>

<td>{{ $product->name }}</td>

<td>{{ number_format($product->price) }}</td>

<td>{{ $product->stock }}</td>

<td>{{ $product->category }}</td>

<td>

<a
href="{{ route('products.show',$product) }}"
class="btn btn-info btn-sm">

Detail

</a>

<a
href="{{ route('products.edit',$product) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form
action="{{ route('products.destroy',$product) }}"
method="POST"
style="display:inline">

@csrf

@method('DELETE')

<button
onclick="return confirm('Hapus produk?')"
class="btn btn-danger btn-sm">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center">

Data tidak ditemukan

</td>

</tr>

@endforelse

</tbody>

</table>

{{ $products->links() }}

</div>

</x-app-layout>