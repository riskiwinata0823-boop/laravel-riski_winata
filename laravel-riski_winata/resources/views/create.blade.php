<x-app-layout>

<div class="container mt-4">

<h2>Tambah Produk</h2>

<form
action="{{ route('products.store') }}"
method="POST">

@csrf

@include('products.form')

</form>

</div>

</x-app-layout>