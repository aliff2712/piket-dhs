<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        {{-- Flash Message --}}
        @if (session()->has('message'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif

        {{-- Header dengan navigasi minggu --}}
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold text-gray-800">Jadwal Piket Kebersihan</h2>
            </div>
            
            <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg">
                <button wire:click="previousWeek" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded">
                    ← Minggu Sebelumnya
                </button>
                
                <div class="text-center">
                    <div class="text-lg font-semibold text-gray-800">
                        {{ \Carbon\Carbon::parse($currentWeekStart)->format('d M Y') }} - 
                        {{ \Carbon\Carbon::parse($currentWeekStart)->endOfWeek()->format('d M Y') }}
                    </div>
                    <button wire:click="currentWeek" class="text-sm text-blue-600 hover:text-blue-800 underline mt-1">
                        Kembali ke Minggu Ini
                    </button>
                </div>
                
                <button wire:click="nextWeek" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded">
                    Minggu Berikutnya →
                </button>
            </div>
        </div>

        {{-- Jadwal Piket Saya --}}
        @if($mySchedule)
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Piket Saya Minggu Ini</h3>
            
            <div class="bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-lg">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <h4 class="text-2xl font-bold text-blue-900 mb-2">{{ $mySchedule->location->name }}</h4>
                        <p class="text-gray-700 mb-4">{{ $mySchedule->location->description }}</p>
                        
                        @if($mySchedule->is_completed)
                            <div class="flex items-center text-green-600">
                                <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold">Sudah Selesai</span>
                                <span class="ml-2 text-sm text-gray-600">
                                    ({{ $mySchedule->completed_at->format('d M Y, H:i') }})
                                </span>
                            </div>
                        @else
                            <div class="flex items-center text-orange-600">
                                <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                                <span class="font-semibold">Belum Selesai</span>
                            </div>
                        @endif
                    </div>
                    
                    <div class="ml-4">
                        <button 
                            wire:click="toggleComplete" 
                            class="{{ $mySchedule->is_completed ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' }} text-white font-bold py-3 px-6 rounded-lg transition duration-200">
                            {{ $mySchedule->is_completed ? 'Batalkan' : 'Tandai Selesai' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Jadwal Semua Orang --}}
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">Jadwal Semua Anggota</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($weekSchedules as $schedule)
                <div class="border rounded-lg p-4 {{ $schedule->is_completed ? 'bg-green-50 border-green-300' : 'bg-gray-50 border-gray-200' }}">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <div class="w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold mr-3">
                                    {{ substr($schedule->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">{{ $schedule->user->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $schedule->location->name }}</p>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 ml-13">{{ $schedule->location->description }}</p>
                        </div>
                        
                        <div class="ml-2">
                            @if($schedule->is_completed)
                                <svg class="w-8 h-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            @else
                                <svg class="w-8 h-8 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
