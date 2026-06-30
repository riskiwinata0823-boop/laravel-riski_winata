<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Produk
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('products.create') }}"
               class="bg-blue-500 text-white px-4 py-2 rounded">
                Tambah Produk
            </a>

            <table class="table-auto w-full mt-5 border">

                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($products as $product)

                    <tr>

                        <td>{{ $product->name }}</td>

                        <td>{{ $product->price }}</td>

                        <td>{{ $product->stock }}</td>

                        <td>{{ $product->category }}</td>

                        <td>

                            <a href="{{ route('products.edit',$product->id) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('products.destroy',$product->id) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>

</x-app-layout>