<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">

            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>


            {{--
            <div class="flex items-center gap-6">


                @role('Admin|Manager')
                <a href="
                 {{ route('products.index') }} 
                    " class="text-blue-600 font-semibold hover:underline">
                    Products
                </a>

                <a href="
                    {{ route('categories.index') }}
                    " class="text-green-600 font-semibold hover:underline">
                    Categories
                </a>
                @endrole


                @role('Admin')
                <a href="
                  {{ route('users.index') }} 
                    " class="text-red-600 font-semibold hover:underline">
                    Users
                </a>
                @endrole

            </div>
            --}}
            <style>
                .menu-links {
                    display: flex;
                    align-items: center;
                    gap:8px;
                    /* yaha se gap control hoga */
                }
            </style>

            <div class="menu-links">

                {{-- Products --}}
                @can('view products')
                    <a href="{{ route('products.index') }}" class="text-blue-600 font-semibold hover:underline">
                        Products
                    </a>
                @endcan

                {{-- Categories --}}
                @can('manage categories')
                    <a href="{{ route('categories.index') }}" class="text-green-600 font-semibold hover:underline">
                        Categories
                    </a>
                @endcan

                {{-- Users --}}
                @can('manage users')
                    <a href="{{ route('users.index') }}" class="text-red-600 font-semibold hover:underline">
                        Users
                    </a>
                @endcan

            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6 text-gray-900">
                    Welcome,
                    {{ auth()->user()->name }}

                    <br><br>

                    Your Role:
                    {{ auth()->user()->roles->first()->name }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>