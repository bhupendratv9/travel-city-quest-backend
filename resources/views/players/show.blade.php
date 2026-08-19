@extends('layouts.master')

@section('content')

<div class="mx-auto" x-data="{ openGame: null }">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-8 flex-wrap gap-4">

        <div>
            <h1 class="text-4xl font-black text-on-surface">
                Player Details
            </h1>
        </div>

        <a href="{{ route('players.index') }}"
            class="inline-flex items-center gap-2 bg-primary text-white px-6 py-4 rounded-2xl">
            <span class="material-symbols-outlined">arrow_back</span>
            Back
        </a>

    </div>

    <div class="grid grid-cols-12 gap-6">

        {{-- PLAYER CARD --}}
        <div class="col-span-12 bg-surface-container-low border rounded-3xl p-8">

            <div class="flex items-center gap-6 mb-8">

                <img src="{{ $player->image ? asset($player->image) : asset('images/default-user.png') }}"
                    class="w-20 h-20 rounded-2xl border object-cover">

                <div>
                    <h2 class="text-2xl font-bold">{{ $player->name }}</h2>
                    <p class="text-on-surface-variant">{{ $player->type }}</p>
                </div>

            </div>

            <div class="grid grid-cols-12 gap-6">

                <div class="col-span-6">
                    <div class="text-sm text-gray-400">Email</div>
                    <div class="font-bold">{{ $player->email }}</div>
                </div>

                <div class="col-span-6">
                    <div class="text-sm text-gray-400">Mobile</div>
                    <div class="font-bold">{{ $player->mobile }}</div>
                </div>

                <div class="col-span-6">
                    <div class="text-sm text-gray-400">Status</div>
                    <div class="font-bold">
                        {{ $player->is_active ? 'Active' : 'Inactive' }}
                    </div>
                </div>

                <div class="col-span-6">
                    <div class="text-sm text-gray-400">Joined</div>
                    <div class="font-bold">
                        {{ $player->created_at?->format('d M Y') }}
                    </div>
                </div>

            </div>

        </div>

        {{-- STATS --}}
        <div class="col-span-12 bg-surface-container-low border rounded-3xl p-8">

            <h2 class="text-2xl font-bold mb-6">Game Statistics</h2>

            <div class="grid grid-cols-12 gap-6">

                @php
                $statCards = [
                ['label'=>'Games Played','value'=>$totalGamesPlayed],
                ['label'=>'Today Score','value'=>$todayScore],
                ['label'=>'Total Score','value'=>$totalScore],
                ['label'=>'Best Score','value'=>$bestScore],
                ['label'=>'Average Score','value'=>number_format($averageScore,2)],
                ['label'=>'Rank','value'=>'#'.$rank],
                ];
                @endphp

                @foreach($statCards as $card)
                <div class="col-span-4 border rounded-2xl p-6">
                    <div class="text-sm text-gray-400">{{ $card['label'] }}</div>
                    <div class="text-3xl font-black">{{ $card['value'] }}</div>
                </div>
                @endforeach

            </div>

        </div>

        {{-- GAME JOURNEY --}}
        <div class="col-span-12 bg-surface-container-low border rounded-3xl p-8">

            <h2 class="text-2xl font-bold mb-6">Game Journey (Advanced Analytics)</h2>

            <div class="space-y-6">

                @foreach($gameJourneys as $game)

                <div class="border rounded-2xl p-5" x-data="{ open: false }">

                    {{-- HEADER --}}
                    <div class="flex justify-between items-center cursor-pointer"
                        @click="open = !open">

                        <div class="font-bold">
                            Game {{ $game['game_uuid'] }}
                        </div>

                        <div class="text-sm text-gray-400">
                            Accuracy {{ $game['accuracy'] }}%
                        </div>

                    </div>

                    {{-- SUMMARY --}}
                    <div class="grid grid-cols-3 gap-4 mt-4">

                        <div>
                            <div class="text-green-400 font-bold">Correct</div>
                            <div>{{ $game['correct'] }}</div>
                        </div>

                        <div>
                            <div class="text-red-400 font-bold">Wrong</div>
                            <div>{{ $game['wrong'] }}</div>
                        </div>

                        <div>
                            <div class="font-bold">Score</div>
                            <div>{{ $game['score'] }}</div>
                        </div>

                    </div>

                    {{-- EXPAND --}}
                    <div x-show="open" x-transition class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                        @foreach($game['questions'] as $qid => $q)

                        <div class="border rounded-xl p-4">

                            {{-- QUESTION HEADER --}}
                            <div class="flex justify-between mb-3">

                                <div class="font-bold">
                                    Question #{{ $qid }}
                                </div>

                                <div class="text-sm text-gray-400">
                                    Accuracy {{ $q['accuracy'] }}%
                                </div>

                            </div>

                            {{-- PROGRESS BAR --}}
                            <div class="w-full bg-gray-700 rounded-full h-2 mb-3">
                                <div class="bg-green-400 h-2 rounded-full"
                                    style="width: {{ $q['accuracy'] }}%"></div>
                            </div>

                            {{-- PIE CHART --}}
                            <canvas id="pie_{{ $game['game_id'] }}_{{ $qid }}"  height="200"></canvas>

                            {{-- ANSWERS --}}
                            <div class="mt-3 text-sm">
                                @foreach($q['answers'] as $a)
                                <div>
                                    Answer ID: {{ $a['answer_id'] }}
                                    <span class="{{ $a['is_correct'] ? 'text-green-400' : 'text-red-400' }}">
                                        {{ $a['is_correct'] ? 'Correct' : 'Wrong' }}
                                    </span>
                                </div>
                                @endforeach
                            </div>

                        </div>

                        @endforeach

                    </div>

                </div>

                @endforeach

            </div>

        </div>

        {{-- TREND --}}
        <!-- <div class="col-span-12 bg-surface-container-low border rounded-3xl p-8">

            <h2 class="text-2xl font-bold mb-4">Performance Trend</h2>

            <canvas id="trendChart"></canvas>

        </div> -->

        {{-- HEATMAP --}}
        <!-- <div class="col-span-12 bg-surface-container-low border rounded-3xl p-8">

            <h2 class="text-2xl font-bold mb-6">Activity Heatmap</h2>

            <div class="grid grid-cols-7 gap-2">

                @foreach($heatmap as $date => $data)

                <div class="border rounded-lg p-3 text-center">

                    <div class="text-xs text-gray-400">{{ $date }}</div>
                    <div class="font-bold">{{ $data['games'] }}</div>
                    <div class="text-xs">Games</div>

                </div>

                @endforeach

            </div>

        </div> -->

        {{-- BADGES --}}
        <div class="col-span-12 bg-surface-container-low border rounded-3xl p-8">

            <h2 class="text-2xl font-bold mb-6">Earned Badges</h2>

            <div class="grid grid-cols-12 gap-6">

                @forelse($earnedBadges as $badge)

                <div class="col-span-4 border rounded-2xl p-6">

                    @if($badge->badge?->icon)
                    <img src="{{ asset($badge->badge->icon) }}" class="w-16 h-16 mb-3">
                    @endif

                    <div class="font-bold">{{ $badge->badge?->name }}</div>

                    <div class="text-sm text-gray-400">
                        Tier: {{ $badge->badge?->tier }}
                    </div>

                    <div class="text-sm">
                        Earned {{ $badge->earned_at?->format('d M Y') }}
                    </div>

                </div>

                @empty

                <div class="col-span-12 text-center text-gray-400">
                    No badges earned
                </div>

                @endforelse

            </div>

        </div>

    </div>
</div>

@endsection


{{-- CHARTS --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        @foreach($gameJourneys as $game)
        @foreach($game['questions'] as $qid => $q)

        new Chart(
            document.getElementById("pie_{{ $game['game_id'] }}_{{ $qid }}"), {
                type: 'pie',
                data: {
                    labels: ['Correct', 'Wrong'],
                    datasets: [{
                        data: @json([$q['correct'], $q['wrong']])
                    }]
                },
                options: {
                    responsive: false, // 👈 IMPORTANT for fixed size
                    maintainAspectRatio: false
                }
            }
        );

        @endforeach
        @endforeach

        const trendData = @json($trend ?? []);

        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: trendData.map(i => i.date),
                datasets: [{
                    label: 'Score Trend',
                    data: trendData.map(i => i.score),
                    borderWidth: 2
                }]
            }
        });

    });
</script>
@endpush