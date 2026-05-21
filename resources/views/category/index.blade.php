<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Categories
            </h2>

            {{-- Create Button --}}
          <a href="{{ route('categories.create') }}"
                class="inline-block bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg shadow !text-white">
                     Create Category
            </a>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-3 text-left">ID</th>
                            <th class="border p-3 text-left">Category Name</th>
                            <th class="border p-3 text-left">Created At</th>
                            <th class="border p-3 text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="border p-3">
                                    {{ $category->id }}
                                </td>

                                <td class="border p-3">
                                    {{ $category->name }}
                                </td>

                                <td class="border p-3">
                                    {{ $category->created_at->format('d M Y') }}
                                </td>

                                <td class="border p-3 text-center">
                                    <div class="flex justify-center gap-3">

                                        {{-- Edit --}}
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded">
                                            Edit
                                        </a>

                                        {{-- Delete --}}
                                        <form action="{{ route('categories.destroy', $category->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                                Delete
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border p-3 text-center">
                                    No Categories Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</x-app-layout>