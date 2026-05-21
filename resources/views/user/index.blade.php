    <x-app-layout>

        <x-slot name="header">
            <div class="flex justify-between items-center">

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Users
                </h2>

            </div>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <table class="w-full border border-gray-300">

                        <thead class="bg-gray-100">
                            <tr class="text-center">

                                <th class="border p-3">ID</th>
                                <th class="border p-3">Name</th>
                                <th class="border p-3">Email</th>
                                <th class="border p-3">Role</th>
                                <th class="border p-3">Permissions</th>
                                <th class="border p-3">Created At</th>
                                <th class="border p-3">Action</th>

                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr class="text-center">

                                    {{-- ID --}}
                                    <td class="border p-3">
                                        {{ $user->id }}
                                    </td>

                                    {{-- Name --}}
                                    <td class="border p-3">
                                        {{ $user->name }}
                                    </td>

                                    {{-- Email --}}
                                    <td class="border p-3">
                                        {{ $user->email }}
                                    </td>

                                    {{-- Roles --}}
                                    <td class="border p-3">
                                        @if($user->roles->isNotEmpty())

                                            @foreach($user->roles as $role)

                                                <span class="bg-green-500  px-2 py-1 rounded text-sm">
                                                    {{ $role->name }}
                                                </span>

                                            @endforeach

                                        @else

                                            <span class="text-red-500">
                                                No Role
                                            </span>

                                        @endif
                                    </td>

                                    {{-- Permissions --}}
                                    <td class="border p-3">

                                        @if($user->getAllPermissions()->isNotEmpty())

                                            @foreach($user->getAllPermissions() as $permission)

                                                <span class="bg-blue-500  px-2 py-1 rounded text-sm">
                                                    {{ $permission->name }}
                                                </span>

                                            @endforeach

                                        @else

                                            <span class="text-red-500">
                                                No Permission
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Created --}}
                                    <td class="border p-3">
                                        {{ $user->created_at->format('d M Y') }}
                                    </td>

                                    {{-- Action --}}
                                    <td class="border p-3">

                                        <div class="flex justify-center gap-2">

                                            {{-- Edit Button --}}
                                            <a href="
                                          {{ route('users.edit', $user->id) }} 
                                            "
                                            class="bg-yellow-500 hover:bg-yellow-600 px-3 py-1 rounded">
                                                Edit
                                            </a>

                                            {{-- Delete Button --}}
                                            <form action="
                                        {{--   {{ route('admin.users.destroy', $user->id) }}--}}   
                                            "
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this user?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="bg-red-500 hover:bg-red-600  px-3 py-1 rounded">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border p-3 text-center">
                                        No Users Found
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </x-app-layout>