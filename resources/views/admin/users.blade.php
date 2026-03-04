@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-2">Manage Users</h1>
                <p class="text-gray-500">View and update user roles from the system.</p>
            </div>
            <div class="bg-primary/10 text-primary px-4 py-2 rounded-lg font-semibold flex items-center gap-2">
                <i class="fa-solid fa-users"></i> Total Users: {{ $users->total() }}
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-gray-50 dark:bg-gray-900/50 text-gray-500 dark:text-gray-400 border-b border-gray-200 dark:border-gray-700">
                            <th class="p-4 font-medium text-sm">User</th>
                            <th class="p-4 font-medium text-sm">Email</th>
                            <th class="p-4 font-medium text-sm">Routines</th>
                            <th class="p-4 font-medium text-sm">Joined</th>
                            <th class="p-4 font-medium text-sm" width="200">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        @if($user->profile_image)
                                            <img src="{{ Storage::url($user->profile_image) }}"
                                                class="w-10 h-10 rounded-full object-cover">
                                        @else
                                            <div
                                                class="w-10 h-10 rounded-full bg-primary/20 text-primary flex items-center justify-center font-bold">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                        @endif
                                        <div class="font-medium">{{ $user->name }}</div>
                                    </div>
                                </td>
                                <td class="p-4 text-gray-500">{{ $user->email }}</td>
                                <td class="p-4"><span
                                        class="px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded text-xs font-semibold">{{ $user->routines_count }}</span>
                                </td>
                                <td class="p-4 text-sm text-gray-500">{{ $user->created_at->format('M d, Y') }}</td>
                                <td class="p-4">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.role', $user) }}" method="POST"
                                            class="flex items-center gap-2">
                                            @csrf
                                            <select name="role"
                                                class="bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 text-sm rounded-lg focus:ring-primary focus:border-primary block w-full p-2">
                                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                            <button type="submit"
                                                class="p-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 rounded text-primary transition-colors"
                                                title="Update Role">
                                                <i class="fa-solid fa-save"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span
                                            class="px-3 py-1 bg-primary/10 text-primary rounded-full text-xs font-semibold select-none flex items-center gap-1 w-fit">
                                            <i class="fa-solid fa-crown"></i> You
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="p-4 border-t border-gray-100 dark:border-gray-700">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection