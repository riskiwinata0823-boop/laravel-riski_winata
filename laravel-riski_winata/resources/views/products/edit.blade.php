<x-app-layout>

<x-slot name="header">
Edit Produk
</x-slot>

<div class="p-6">

<form action="{{ route('products.update',$product->id) }}" method="POST">

@csrf
@method('PUT')

<input type="text" name="name" value="{{ $product->name }}"><br><br>

<input type="text" name="description" value="{{ $product->description }}"><br><br>

<input type="number" name="price" value="{{ $product->price }}"><br><br>

<input type="number" name="stock" value="{{ $product->stock }}"><br><br>

<input type="text" name="category" value="{{ $product->category }}"><br><br>

<button type="submit">

Update

</button>

</form>

</div>

</x-app-layout>