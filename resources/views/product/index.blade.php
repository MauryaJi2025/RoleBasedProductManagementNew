<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Products
            </h2>
            {{-- Create Button --}}
            @can('create products')
                <a href="{{ route('products.create') }}"
                    class="inline-block bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg shadow">
                    Create Product
                </a>
            @endcan
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr class="text-center">
                            <th class="border p-3">ID</th>
                            <th class="border p-3">Image</th>
                            <th class="border p-3">Product Name</th>
                            <th class="border p-3">Description</th>
                            <th class="border p-3">Price</th>
                            <th class="border p-3">Category</th>
                            <th class="border p-3">Created At</th>
                            @canany(['edit products', 'delete products'])
                                <th class="border p-3">Action</th>
                            @endcanany
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($products as $product)
                            <tr class="text-center">
                                <td class="border p-3">
                                    {{ $product->id }}
                                </td>

                              
                                <td class="border p-3">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image"
                                        class="w-16 h-16 object-cover rounded mx-auto">
                                </td>

                               
                                <td class="border p-3">
                                    {{ $product->name }}
                                </td>

                               
                                <td class="border p-3">
                                    {{ $product->description }}
                                </td>

                               
                                <td class="border p-3">
                                    ₹{{ $product->price }}
                                </td>

                               
                                <td class="border p-3">
                                    {{ $product->category->name ?? 'N/A' }}
                                </td>

                             
                                <td class="border p-3">
                                    {{ $product->created_at->format('d M Y') }}
                                </td>

                               
                                <td class="border p-3">
                                    <div class="flex justify-center gap-3">

                                      
                                        @can('edit products')
                                            <a href="{{ route('products.edit', $product->id) }}"
                                                class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded">
                                                Edit
                                            </a>
                                        @endcan

                                        {{-- Delete --}}
                                        @can('delete products')
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                                    Delete
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="border p-3 text-center">
                                    No Products Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</x-app-layout>