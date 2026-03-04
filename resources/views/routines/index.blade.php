@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div>
            <h1 class="text-3xl font-bold">Manage Routine</h1>
            <p class="text-gray-500">Create new habits and activate them to start tracking.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-6">
                @if($draftRoutine && !$activeRoutine)
                    <!-- Draft Routine Designer -->
                    <div
                        class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-xl border border-primary/20 bg-gradient-to-br from-white to-primary/5 dark:from-gray-800 dark:to-primary/10 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <i class="fa-solid fa-compass text-8xl"></i>
                        </div>
                        <div class="flex justify-between items-start mb-1 relative z-10">
                            <h3 class="text-xl font-bold">{{ $draftRoutine->name }}</h3>
                            <form action="{{ route('routines.destroy', $draftRoutine->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this draft routine?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Delete Draft">
                                    <i
                                        class="fa-solid fa-trash items-center flex justify-center w-8 h-8 rounded-full bg-red-100 dark:bg-red-900/30"></i>
                                </button>
                            </form>
                        </div>
                        <p class="text-xs text-primary mb-4 font-semibold uppercase relative z-10 tracking-wider">Draft Routine
                            &bull; Goal: {{ $draftRoutine->target_days }} Days</p>

                        <div class="space-y-3 mb-6 relative z-10 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                            @foreach($draftRoutine->tasks as $task)
                                <div
                                    class="bg-white dark:bg-gray-700 p-3 rounded-lg shadow-sm text-sm border border-gray-100 dark:border-gray-600 flex justify-between items-center group">
                                    <span class="font-medium">{{ $task->title }}</span>
                                    <span class="text-xs text-gray-400 uppercase tracking-wide">{{ $task->type }}</span>
                                </div>
                            @endforeach

                            @if($draftRoutine->tasks->count() === 0)
                                <p class="text-center text-gray-500 text-sm py-4">No tasks added yet.</p>
                            @endif
                        </div>

                        <form action="{{ route('tasks.store', $draftRoutine->id) }}" method="POST"
                            class="space-y-3 relative z-10 mb-6 border-t border-gray-200 dark:border-gray-600 pt-4">
                            @csrf
                            <input type="text" name="title" placeholder="New Task (e.g. Read 10 Pages)"
                                class="w-full px-4 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-primary focus:border-primary"
                                required>
                            <div class="flex gap-2">
                                <select name="type"
                                    class="w-1/2 px-2 py-2 bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-lg text-sm">
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                </select>
                                <button type="submit"
                                    class="w-1/2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-800 dark:text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    Add Task
                                </button>
                            </div>
                        </form>

                        @if($draftRoutine->tasks->count() > 0)
                            <form action="{{ route('routines.activate', $draftRoutine->id) }}" method="POST" class="relative z-10">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-primary hover:bg-primary/90 text-white p-3 rounded-lg font-bold shadow-lg shadow-primary/30 transition-transform transform hover:-translate-y-1">
                                    <i class="fa-solid fa-lock mr-2"></i> Lock & Activate
                                </button>
                                <p class="text-xs text-center text-gray-500 mt-2">Once locked, routine cannot be modified.</p>
                            </form>
                        @endif
                    </div>
                @endif

                @if($activeRoutine)
                    <div
                        class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-6 text-center">
                        <i class="fa-solid fa-lock text-4xl text-green-500 mb-2"></i>
                        <h3 class="text-lg font-bold text-green-700 dark:text-green-400 mb-1">Routine is Active</h3>
                        <p class="text-sm text-green-600 dark:text-green-500 mb-4">You have a routine currently in progress! If
                            you create and activate a new one, the current one will be disabled.</p>
                        <a href="{{ route('dashboard') }}"
                            class="inline-block px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition">
                            View Dashboard
                        </a>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <!-- Create New Routine -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow border border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold mb-4 flex items-center gap-2"><i class="fa-solid fa-plus-circle text-gray-400"></i>
                        Create New Routine</h3>
                    <form action="{{ route('routines.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <input type="text" name="name" placeholder="e.g. Summer Body Routine"
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-primary focus:border-primary"
                                required>
                        </div>
                        <div>
                            <input type="number" name="target_days" placeholder="Target Days (e.g. 30)" min="1" max="365"
                                class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-lg text-sm focus:ring-primary focus:border-primary"
                                required>
                        </div>
                        <button type="submit"
                            class="w-full bg-gray-800 dark:bg-gray-700 hover:bg-black dark:hover:bg-gray-600 text-white p-3 rounded-lg text-sm font-medium transition-colors mt-2">
                            Create Routine Draft
                        </button>
                        @if($activeRoutine)
                            <p class="text-xs text-red-500 mt-2 text-center"><i class="fa-solid fa-triangle-exclamation"></i>
                                Activating a new routine will archive the current one.</p>
                        @endif
                    </form>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow border border-gray-100 dark:border-gray-700">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-12 h-12 rounded-full bg-secondary/20 text-secondary flex items-center justify-center text-xl">
                            <i class="fa-solid fa-fire"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Your Progress matters</p>
                            <p class="font-bold text-lg">Consistency is Key.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection