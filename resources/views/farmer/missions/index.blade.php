@extends('layouts.dashboard')

@section('title', 'Mission Planner | WePlan(t)')
@section('page-title', 'Mission Planner')

@section('content')
    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-2xl p-6 text-white animate-fade-in">
            <div>
                <h2 class="text-2xl font-bold mb-2">Mission Planner</h2>
                <p class="text-green-50">Kelola mission drone Anda (Mission dibuat otomatis dari hasil Auto Scan)</p>
            </div>
        </div>

        {{-- Missions List --}}
        @if($missions->count() > 0)
            <div class="grid gap-4">
                @foreach($missions as $mission)
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-xl font-bold text-green-900">{{ $mission->name }}</h3>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if($mission->status === 'active') bg-green-100 text-green-700
                                        @elseif($mission->status === 'saved') bg-blue-100 text-blue-700
                                        @elseif($mission->status === 'completed') bg-gray-100 text-gray-700
                                        @else bg-yellow-100 text-yellow-700
                                        @endif">
                                        {{ ucfirst($mission->status) }}
                                    </span>
                                </div>
                                @if($mission->description)
                                    <p class="text-green-700 mb-3">{{ $mission->description }}</p>
                                @endif
                                <div class="flex items-center gap-6 text-sm text-green-600">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM9 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM9 18.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 18.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 18.75a.75.75 0 100-1.5.75.75 0 000 1.5z" />
                                        </svg>
                                        <span>{{ $mission->waypoints->count() }} Waypoint</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13l4-4 4 4M3 21h18M3 5l4 4 4-4" />
                                        </svg>
                                        <span>Alt: {{ $mission->default_altitude }}m</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        <span>Speed: {{ $mission->default_speed }} m/s</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>{{ $mission->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('farmer.missions.show', $mission->id) }}" class="px-4 py-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition font-semibold text-sm">
                                    Detail
                                </a>
                                <a href="{{ route('farmer.missions.edit', $mission->id) }}" class="px-4 py-2 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition font-semibold text-sm">
                                    Edit
                                </a>
                                <form action="{{ route('farmer.missions.destroy', $mission->id) }}" method="POST" class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition font-semibold text-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-green-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM9 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM9 18.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM12 18.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 6.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 12.75a.75.75 0 100-1.5.75.75 0 000 1.5zM15 18.75a.75.75 0 100-1.5.75.75 0 000 1.5z" />
                </svg>
                <p class="text-green-600 font-semibold text-lg mb-2">Belum ada mission</p>
                <p class="text-green-500">Mission akan dibuat otomatis setelah melakukan Auto Scan di Kontrol Drone</p>
            </div>
        @endif
    </div>
@endsection


