@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold">Mental Wellness & Journal</h1>
                <p class="text-gray-500">Track your mood, practice gratitude, and reflect on your days.</p>
            </div>

            <div
                class="flex gap-2 p-1 bg-white dark:bg-gray-800 rounded-lg shadow items-center border border-gray-200 dark:border-gray-700">
                <div class="p-2 px-4 font-semibold text-primary">
                    {{ \Carbon\Carbon::parse($date)->format('l, F jS') }}
                </div>
                <span class="bg-primary text-white p-2 px-4 rounded text-sm font-medium cursor-default">Today</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Form -->
            <div class="lg:col-span-2 space-y-6">
                <form action="{{ route('journal.store') }}" method="POST"
                    class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 space-y-6">
                    @csrf
                    <!-- Mood Tracker -->
                    <div>
                        <label class="block text-sm font-bold mb-3 text-gray-700 dark:text-gray-300">How are you feeling
                            today?</label>
                        <div class="flex justify-between items-center gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer group flex-1">
                                    <input type="radio" name="mood_score" value="{{ $i }}" class="hidden peer" {{ (old('mood_score', $journal->mood_score ?? null) == $i) ? 'checked' : '' }} required>
                                    <div
                                        class="bg-gray-50 dark:bg-gray-900 border-2 border-transparent peer-checked:border-primary peer-checked:bg-primary/5 rounded-xl p-4 flex flex-col items-center justify-center transition-all hover:bg-gray-100 dark:hover:bg-gray-700/50">
                                        <span class="text-3xl mb-2">
                                            @if($i == 1) 😢
                                            @elseif($i == 2) 😕
                                            @elseif($i == 3) 😐
                                            @elseif($i == 4) 🙂
                                            @else 🤩
                                            @endif
                                        </span>
                                        <span class="text-xs text-gray-400 font-semibold uppercase tracking-wider">
                                            @if($i == 1) Bad
                                            @elseif($i == 2) Down
                                            @elseif($i == 3) Okay
                                            @elseif($i == 4) Good
                                            @else Great
                                            @endif
                                        </span>
                                    </div>
                                </label>
                            @endfor
                        </div>
                    </div>

                    <!-- Gratitude -->
                    <div>
                        <label class="block text-sm font-bold mb-2 text-gray-700 dark:text-gray-300">What are you grateful
                            for today?</label>
                        <textarea name="gratitude_text" rows="2" placeholder="I am grateful for..."
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-xl text-sm focus:ring-primary focus:border-primary transition-colors resize-none">{{ old('gratitude_text', $journal->gratitude_text ?? '') }}</textarea>
                    </div>

                    <!-- Notes / Journal -->
                    <div>
                        <label class="block text-sm font-bold mb-2 text-gray-700 dark:text-gray-300">Daily Journal</label>
                        <textarea name="notes" rows="5" placeholder="Write about your day, thoughts, or reflections..."
                            class="w-full px-4 py-3 bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-600 rounded-xl text-sm focus:ring-primary focus:border-primary transition-colors">{{ old('notes', $journal->notes ?? '') }}</textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                            <i class="fa-solid fa-save"></i> Save Today's Journal
                        </button>
                    </div>
                </form>
            </div>

            <!-- Sidebar / History -->
            <div class="space-y-6">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow border border-gray-100 dark:border-gray-700">
                    <h3 class="font-bold mb-4 flex items-center gap-2"><i
                            class="fa-solid fa-clock-rotate-left text-primary"></i> Past Entries</h3>

                    <div class="space-y-4 max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                        @forelse($pastJournals as $past)
                            <div class="p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-100 dark:border-gray-700">
                                <div class="flex items-center justify-between mb-2">
                                    <span
                                        class="text-xs font-bold text-gray-500 uppercase">{{ \Carbon\Carbon::parse($past->date)->format('M d, Y') }}</span>
                                    <span class="text-xl">
                                        @if($past->mood_score == 1) 😢
                                        @elseif($past->mood_score == 2) 😕
                                        @elseif($past->mood_score == 3) 😐
                                        @elseif($past->mood_score == 4) 🙂
                                        @elseif($past->mood_score == 5) 🤩
                                        @endif
                                    </span>
                                </div>
                                @if($past->gratitude_text)
                                    <p
                                        class="text-sm italic text-gray-600 dark:text-gray-400 border-l-2 border-primary pl-2 mb-2 line-clamp-2">
                                        "{{ $past->gratitude_text }}"</p>
                                @endif
                                @if($past->notes)
                                    <p class="text-sm text-gray-700 dark:text-gray-300 line-clamp-3">{{ $past->notes }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-4">No past entries found.</p>
                        @endforelse
                    </div>
                </div>

                <div
                    class="bg-gradient-to-br from-primary/10 to-transparent dark:from-primary/5 rounded-xl p-6 border border-primary/20 text-center">
                    <i class="fa-solid fa-book-open text-primary text-3xl mb-3"></i>
                    <h3 class="font-bold text-primary mb-2">Benefits of Journaling</h3>
                    <p class="text-xs text-gray-600 dark:text-gray-400">Regular reflection improves mental clarity, boosts
                        mood, and helps track correlations with your daily habits.</p>
                </div>
            </div>
        </div>
    </div>
@endsection