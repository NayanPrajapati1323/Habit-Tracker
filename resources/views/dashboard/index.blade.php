@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold">Hello, {{ explode(' ', auth()->user()->name)[0] }}! 👋</h1>
            <p class="text-gray-500">Here's your habit progress for today.</p>
        </div>
        
        <div class="flex gap-2 p-1 bg-white dark:bg-gray-800 rounded-lg shadow items-center border border-gray-200 dark:border-gray-700">
            <div class="p-2 px-4 font-semibold text-primary">
                {{ \Carbon\Carbon::parse($date)->format('l, F jS') }}
            </div>
            <span class="bg-primary text-white p-2 px-4 rounded text-sm font-medium cursor-default">Today</span>
        </div>
    </div>

    <!-- Gamification Banner -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow border border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Level</p>
                <h3 class="text-2xl font-bold text-primary" id="ui-level">{{ auth()->user()->level }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                <i class="fa-solid fa-star"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow border border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Total XP</p>
                <h3 class="text-2xl font-bold text-green-500" id="ui-xp">{{ auth()->user()->xp_points }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-green-500/10 flex items-center justify-center text-green-500">
                <i class="fa-solid fa-khanda"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow border border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Current Streak</p>
                <h3 class="text-2xl font-bold text-orange-500">{{ auth()->user()->current_streak }} 🔥</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-orange-500/10 flex items-center justify-center text-orange-500">
                <i class="fa-solid fa-fire"></i>
            </div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded-xl shadow border border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider font-bold">Longest Streak</p>
                <h3 class="text-2xl font-bold text-purple-500">{{ auth()->user()->longest_streak }}</h3>
            </div>
            <div class="w-10 h-10 rounded-full bg-purple-500/10 flex items-center justify-center text-purple-500">
                <i class="fa-solid fa-trophy"></i>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <!-- Main Content -->
        <div class="space-y-6">
            @if($activeRoutine)
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700 relative">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-6 border-b border-gray-100 dark:border-gray-700 pb-4">
                            <h2 class="text-2xl font-bold flex items-center gap-2">
                                <i class="fa-solid fa-layer-group text-primary"></i> 
                                {{ $activeRoutine->name }}
                            </h2>
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold select-none flex items-center gap-1">
                                    <i class="fa-solid fa-flag text-[10px]"></i> Goal: {{ $activeRoutine->target_days }} {{ Str::plural('Day', $activeRoutine->target_days) }}
                                </span>
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold select-none flex items-center gap-1">
                                    <i class="fa-solid fa-lock text-[10px]"></i> Locked & Active
                                </span>
                                <form action="{{ route('routines.destroy', $activeRoutine->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this routine? All tasks and progress will be lost!');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition" title="Delete Routine">
                                        <i class="fa-solid fa-trash bg-red-100 dark:bg-red-900/30 p-2 rounded-full"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        @if($activeRoutine->tasks->count() > 0)
                            <form action="{{ route('routines.log-daily', $activeRoutine->id) }}" method="POST" id="daily-routine-form">
                                @csrf
                                <input type="hidden" name="date" value="{{ $date }}">
                                <div class="space-y-4">
                                    @foreach($activeRoutine->tasks as $task)
                                        @php
                                            $log = $logs->get($task->id);
                                            $isCompleted = $log ? $log->is_completed : false;
                                        @endphp
                                        <label class="flex items-center justify-between p-4 rounded-xl shadow-sm border transaction-colors duration-200 cursor-pointer select-none 
                                                    {{ $isCompleted ? 'bg-primary/5 border-primary/20 dark:bg-primary/10' : 'bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 hover:border-primary/50' }}"
                                                    id="label-{{ $task->id }}">
                                            <div class="flex items-center gap-4">
                                                <input type="checkbox" name="tasks[]" value="{{ $task->id }}" class="hidden task-checkbox" {{ $isCompleted ? 'checked' : '' }} onchange="updateExpectedXp()">
                                                <div class="text-2xl outline-none transition-colors duration-200 {{ $isCompleted ? 'text-green-500' : 'text-gray-400 hover:text-primary' }}"
                                                    id="btn-{{ $task->id }}">
                                                    <i class="{{ $isCompleted ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle' }}" id="icon-{{ $task->id }}"></i>
                                                </div>
                                                <span class="font-medium text-lg {{ $isCompleted ? 'line-through text-gray-400' : '' }}" id="text-{{ $task->id }}">
                                                    {{ $task->title }}
                                                    @if($task->type === 'weekly')
                                                        <span class="ml-2 px-2 py-0.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded text-[10px] uppercase font-bold text-xs top-[-2px] relative border border-purple-200 dark:border-purple-800">Weekly</span>
                                                    @endif
                                                </span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                
                                <div class="mt-6 flex justify-between items-center bg-gray-50 dark:bg-gray-900 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                                    <div>
                                        <span class="text-xs text-gray-500 font-bold uppercase tracking-wider block mb-1">Expected Daily XP</span>
                                        <h4 class="text-2xl font-bold text-primary flex items-center gap-2"><span id="expected-xp-display">0 XP</span> <span class="text-sm font-normal text-gray-400" id="bonus-xp-display"></span></h4>
                                    </div>
                                    <button type="submit" class="bg-primary hover:bg-primary/90 text-white font-bold py-3 px-6 md:px-8 rounded-xl shadow transition-transform hover:-translate-y-1 flex items-center gap-2">
                                        <i class="fa-solid fa-cloud-arrow-up"></i> <span class="hidden sm:inline">Save Daily Progress</span>
                                    </button>
                                </div>
                            </form>
                        @else
                            <p class="text-gray-500 text-center py-6">No tasks added to this routine yet.</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 overflow-x-auto">
                    <h3 class="text-xl font-bold mb-4 flex items-center gap-2"><i class="fa-solid fa-calendar-check text-primary"></i> Monthly Habit Tracker - {{ today()->format('F Y') }}</h3>
                    <table class="w-full text-center border-collapse text-sm">
                        <thead>
                            <tr>
                                <th class="border border-gray-200 dark:border-gray-700 p-2 text-left min-w-[150px] sticky left-0 bg-white dark:bg-gray-800 z-10 shadow-[1px_0_0_0_#e5e7eb] dark:shadow-[1px_0_0_0_#374151]">Habits / Goals</th>
                                @for ($i = 1; $i <= $daysInMonth; $i++)
                                    <th class="border border-gray-200 dark:border-gray-700 p-1 min-w-[30px] {{ $i === $currentDay ? 'bg-primary/10 text-primary font-bold' : 'text-gray-500 font-medium' }}">{{ $i }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activeRoutine->tasks as $task)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="border border-gray-200 dark:border-gray-700 p-2 text-left sticky left-0 bg-white dark:bg-gray-800 z-10 font-medium truncate max-w-[200px] shadow-[1px_0_0_0_#e5e7eb] dark:shadow-[1px_0_0_0_#374151]" title="{{ $task->title }}">
                                        {{ $task->title }}
                                    </td>
                                    @for ($i = 1; $i <= $daysInMonth; $i++)
                                        @php
                                            $cell = $monthlyGrid[$task->id][$i];
                                            $status = $cell['status'];
                                        @endphp
                                        <td id="grid-cell-{{ $task->id }}-{{ $i }}" class="border border-gray-200 dark:border-gray-700 p-1 font-bold 
                                            {{ $i === $currentDay ? 'bg-primary/5' : '' }}
                                            {{ $status === 'O' ? 'text-green-500' : '' }}
                                            {{ $status === 'X' ? 'text-red-500' : '' }}
                                            {{ $status === '-' ? 'bg-gray-100 dark:bg-gray-900 text-gray-300 dark:text-gray-600' : '' }}
                                        ">
                                            @if($status === 'O') O @elseif($status === 'X') X @elseif($status === '-') - @elseif($status === 'pending') <span class="text-gray-300 dark:text-gray-600">.</span> @endif
                                        </td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-xl border border-gray-100 dark:border-gray-700">
                    <h3 class="text-xl font-bold mb-4 flex items-center gap-2"><i class="fa-solid fa-chart-area text-secondary"></i> Your Growth (Last {{ min($activeRoutine->target_days, 30) }} Days)</h3>
                    <div class="h-64 w-full">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>
                
            @else
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700 p-8 text-center flex flex-col items-center justify-center min-h-[400px]">
                    <div class="w-20 h-20 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-clipboard-list text-3xl text-gray-400 dark:text-gray-500"></i>
                    </div>
                    <h2 class="text-2xl font-bold mb-2">No Active Routine found!</h2>
                    <p class="text-gray-500 mb-6">Create a routine, add your daily tasks, and activate it to start tracking.</p>
                    <a href="{{ route('routines.index') }}" class="bg-primary hover:bg-primary/90 text-white font-medium py-3 px-6 rounded-lg transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-plus-circle"></i> Create Your First Routine
                    </a>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    const CSRF_TOKEN = '{{ csrf_token() }}';
    const currentDate = '{{ $date }}';

    const totalTasks = {{ $activeRoutine ? $activeRoutine->tasks->count() : 0 }};
    
    function updateExpectedXp() {
        let checkedCount = 0;
        
        $('.task-checkbox').each(function() {
            let taskId = $(this).val();
            let label = $(`#label-${taskId}`);
            let btn = $(`#btn-${taskId}`);
            let icon = $(`#icon-${taskId}`);
            let textSpan = $(`#text-${taskId}`);
            
            if ($(this).is(':checked')) {
                checkedCount++;
                label.addClass('bg-primary/5 border-primary/20 dark:bg-primary/10').removeClass('bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 hover:border-primary/50');
                btn.addClass('text-green-500').removeClass('text-gray-400 hover:text-primary');
                icon.addClass('fa-solid fa-circle-check').removeClass('fa-regular fa-circle');
                textSpan.addClass('line-through text-gray-400');
            } else {
                label.removeClass('bg-primary/5 border-primary/20 dark:bg-primary/10').addClass('bg-gray-50 dark:bg-gray-900 border-gray-200 dark:border-gray-700 hover:border-primary/50');
                btn.removeClass('text-green-500').addClass('text-gray-400 hover:text-primary');
                icon.removeClass('fa-solid fa-circle-check').addClass('fa-regular fa-circle');
                textSpan.removeClass('line-through text-gray-400');
            }
        });
        
        let expectedXp = 0;
        let bonus = '';
        if (totalTasks > 0) {
            let xpPerTask = Math.floor(100 / totalTasks);
            expectedXp = checkedCount * xpPerTask;
            if (checkedCount === totalTasks) {
                expectedXp = 100;
                bonus = '(Routine Maxed!)';
            }
        }
        
        $('#expected-xp-display').text(expectedXp + ' XP');
        $('#bonus-xp-display').text(bonus);
    }

    // Call on load
    if (totalTasks > 0) {
        updateExpectedXp();
    }

    @if($activeRoutine && count($graphLabels) > 0)
        const ctx = document.getElementById('growthChart').getContext('2d');
        const isDarkMode = document.documentElement.className.includes('dark');
        
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.5)'); // Primary color
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($graphLabels) !!},
                datasets: [{
                    label: 'Completion %',
                    data: {!! json_encode($graphData) !!},
                    borderColor: '#4f46e5',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#4f46e5',
                    pointHoverBackgroundColor: '#4f46e5',
                    pointHoverBorderColor: '#fff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4 // Smooth curve
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(17, 24, 39, 0.8)',
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return context.parsed.y + '% Completed';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: {
                            color: isDarkMode ? 'rgba(255, 255, 255, 0.05)' : 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            stepSize: 20,
                            callback: function(value) { return value + "%" },
                            color: isDarkMode ? '#9ca3af' : '#6b7280'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: isDarkMode ? '#9ca3af' : '#6b7280'
                        }
                    }
                }
            }
        });
    @endif
</script>
<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: rgba(156, 163, 175, 0.5);
        border-radius: 20px;
    }
</style>
@endpush
