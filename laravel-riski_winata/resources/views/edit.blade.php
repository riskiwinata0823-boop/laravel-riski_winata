<x-app-layout>

<div class="container mt-4">

<h2>Edit Produk</h2>

<form
action="{{ route('products.update',$product) }}"
method="POST">

@csrf

@method('PUT')

@include('products.form')

</form>

</div>

</x-app-layout>