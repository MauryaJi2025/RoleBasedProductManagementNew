<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit User Role
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <form action="{{ route('users.update', $user->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Name
                        </label>

                        <input type="text"
                               value="{{ $user->name }}"
                               disabled
                               class="w-full border rounded p-2 bg-gray-100">

                    </div>
                    {{-- Email --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Email
                        </label>

                        <input type="text"
                               value="{{ $user->email }}"
                               disabled
                               class="w-full border rounded p-2 bg-gray-100">

                    </div>

                    {{-- Role --}}
                    <div class="mb-4">

                        <label class="block mb-2 font-medium">
                            Select Role
                        </label>

                        <select name="role"
                                class="w-full border rounded p-2">

                            <option value="">
                                Select Role
                            </option>

                            @foreach($roles as $role)

                                <option value="{{ $role->name }}"
                                    {{ $user->roles->first()?->name == $role->name ? 'selected' : '' }}>

                                    {{ $role->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('role')
                            <span class="text-red-500 text-sm">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded">
                        Update Role
                    </button>
                </form>

            </div>

        </div>

    </div>

</x-app-layout>