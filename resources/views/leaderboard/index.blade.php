@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6 relative">

        <!-- Confetti logic when you reach top 3 maybe? -->

        <div
            class="text-center bg-gradient-to-r from-primary to-purple-600 rounded-3xl p-10 shadow-2xl relative overflow-hidden">
            <div class="absolute -right-10 -top-10 opacity-10">
                <i class="fa-solid fa-trophy text-[15rem] text-white"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-white mb-2 relative z-10 drop-shadow-md">Global Leaderboard</h1>
            <p class="text-white/80 font-medium text-lg relative z-10">See where you stand amongst top habit builders
                worldwide.</p>
        </div>

        <!-- Stats summary of the current user -->
        <div
            class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl border border-gray-100 dark:border-gray-700 flex flex-col md:flex-row items-center justify-around text-center gap-6">
            <div>
                <p class="text-gray-500 uppercase font-bold text-xs tracking-wider">Your Rank</p>
                @php
                    $myRank = $topUsers->search(function ($user) {
                        return $user->id === auth()->id(); });
                    $rankDisplay = $myRank === false ? 'Unranked' : '#' . ($myRank + 1);
                @endphp
                <h2 class="text-3xl font-extrabold text-primary">{{ $rankDisplay }}</h2>
            </div>
            <div class="hidden md:block w-px h-12 bg-gray-200 dark:bg-gray-700"></div>
            <div>
                <p class="text-gray-500 uppercase font-bold text-xs tracking-wider">Your Level</p>
                <h2 class="text-3xl font-extrabold text-purple-500">{{ auth()->user()->level }}</h2>
            </div>
            <div class="hidden md:block w-px h-12 bg-gray-200 dark:bg-gray-700"></div>
            <div>
                <p class="text-gray-500 uppercase font-bold text-xs tracking-wider">Total XP</p>
                <h2 class="text-3xl font-extrabold text-green-500">{{ auth()->user()->xp_points }}</h2>
            </div>
            <div class="hidden md:block w-px h-12 bg-gray-200 dark:bg-gray-700"></div>
            <div>
                <p class="text-gray-500 uppercase font-bold text-xs tracking-wider">Best Streak</p>
                <h2 class="text-3xl font-extrabold text-orange-500">{{ auth()->user()->longest_streak }} 🔥</h2>
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="p-6 border-b border-gray-100 dark:border-gray-700">
                <h3 class="font-bold flex items-center gap-2 text-xl"><i
                        class="fa-solid fa-ranking-star text-yellow-500"></i> Top 50 Users</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <tr
                            class="bg-gray-50/50 dark:bg-gray-900/50 text-gray-400 text-xs uppercase tracking-wider font-semibold border-b border-gray-100 dark:border-gray-700">
                            <th class="py-4 px-6 text-center w-16">Rank</th>
                            <th class="py-4 px-6">User</th>
                            <th class="py-4 px-6 text-center">Level</th>
                            <th class="py-4 px-6 text-right">Total XP</th>
                            <th class="py-4 px-6 text-center">Longest Streak</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach($topUsers as $index => $user)
                            @php
                                $isMe = $user->id === auth()->id();
                                $isTop3 = $index < 3;
                                $rowClass = $isMe ? 'bg-primary/5 dark:bg-primary/10 border-l-4 border-l-primary' : 'hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors border-l-4 border-l-transparent';
                            @endphp
                            <tr class="{{ $rowClass }} border-b border-gray-100 dark:border-gray-700/50 last:border-0">
                                <td class="py-4 px-6 text-center font-bold text-lg">
                                    @if($index === 0)
                                        <span class="text-yellow-500 drop-shadow-md"><i class="fa-solid fa-crown"></i> 1</span>
                                    @elseif($index === 1)
                                        <span class="text-gray-400 drop-shadow-md"><i class="fa-solid fa-medal"></i> 2</span>
                                    @elseif($index === 2)
                                        <span class="text-amber-700 drop-shadow-md"><i class="fa-solid fa-medal"></i> 3</span>
                                    @else
                                        <span class="text-gray-400">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 flex items-center gap-3">
                                    @if($user->profile_image)
                                        <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Avatar"
                                            class="w-10 h-10 rounded-full object-cover border-2 {{ $isTop3 ? 'border-yellow-400' : 'border-gray-200 dark:border-gray-700' }}">
                                    @else
                                        <div
                                            class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-purple-500 text-white flex items-center justify-center font-bold border-2 {{ $isTop3 ? 'border-yellow-400 shadow-md' : 'border-transparent' }}">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <span class="font-bold block {{ $isMe ? 'text-primary' : '' }}">{{ $user->name }}</span>
                                        @if($isMe) <span
                                            class="text-[10px] uppercase tracking-wide bg-primary/10 text-primary px-2 py-0.5 rounded font-bold">You</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <span
                                        class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold px-3 py-1 rounded-full text-xs">
                                        Lvl {{ $user->level }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right font-extrabold text-green-500">
                                    {{ number_format($user->xp_points) }} XP
                                </td>
                                <td class="py-4 px-6 text-center font-medium text-orange-500">
                                    {{ $user->longest_streak }} 🔥
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection