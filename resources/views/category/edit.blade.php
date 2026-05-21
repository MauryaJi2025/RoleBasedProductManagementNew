<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Create Category
            </h2>

            <a href="{{ route('categories.index') }}"
               class="inline-block bg-gray-600 hover:bg-gray-700 px-4 py-2 rounded-lg shadow !text-white">
                Back
            </a>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('categories.update',$category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    {{-- Category Name --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Category Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ $category->name }}"
                               placeholder="Enter category name"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">

                        @error('name')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-lg shadow !text-white">
                            Update Category
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>