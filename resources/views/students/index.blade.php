@extends('layouts.master')

@section('content')

<!-- Success Message -->
@if(session('success'))
<div class="bg-gradient-to-r from-emerald-500 to-green-400 text-white px-6 py-4 rounded-2xl mb-6 font-semibold shadow-lg shadow-green-500/30 flex items-center gap-3 animate-fade-in-down">
    <span class="text-xl">✅</span>
    {{ session('success') }}
</div>
@endif

<!-- Page Header -->
<div class="bg-gradient-to-r from-purple-600 via-purple-500 to-indigo-600 text-white p-6 md:p-8 rounded-2xl mb-6 flex flex-col md:flex-row justify-between items-center gap-4 shadow-xl shadow-purple-500/30 animate-fade-in-down">
    <h2 class="text-2xl md:text-3xl font-bold tracking-wide drop-shadow-md">
        🎓 Students Management
    </h2>
    <a href="/students/create" class="bg-gradient-to-r from-emerald-500 to-green-400 px-6 py-3 rounded-full font-semibold shadow-lg shadow-green-500/40 hover:-translate-y-1 hover:scale-105 hover:shadow-xl hover:shadow-green-500/50 transition-all duration-300 flex items-center gap-2">
        <span>➕</span> Add New Student
    </a>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 animate-fade-in-up">
    
    <!-- Total Students -->
    <div class="bg-white rounded-2xl p-6 shadow-xl hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-purple-600 to-indigo-600"></div>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl flex items-center justify-center text-2xl shadow-lg shadow-purple-500/40 group-hover:scale-110 transition-transform duration-300">
                👥
            </div>
            <div>
                <h4 class="text-3xl font-bold text-gray-800">{{ count($students) }}</h4>
                <p class="text-gray-500 font-medium">Total Students</p>
            </div>
        </div>
    </div>
    
    <!-- Present Today -->
    <div class="bg-white rounded-2xl p-6 shadow-xl hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-green-400"></div>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-r from-emerald-500 to-green-400 rounded-xl flex items-center justify-center text-2xl shadow-lg shadow-green-500/40 group-hover:scale-110 transition-transform duration-300">
                ✅
            </div>
            <div>
                <h4 class="text-3xl font-bold text-gray-800">{{ $presentCount }}</h4>
                <p class="text-gray-500 font-medium">Present Today</p>
            </div>
        </div>
    </div>
    
    <!-- Absent Today -->
    <div class="bg-white rounded-2xl p-6 shadow-xl hover:-translate-y-2 hover:shadow-2xl transition-all duration-300 relative overflow-hidden group">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-500 to-orange-500"></div>
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 bg-gradient-to-r from-red-500 to-orange-500 rounded-xl flex items-center justify-center text-2xl shadow-lg shadow-red-500/40 group-hover:scale-110 transition-transform duration-300">
                ❌
            </div>
            <div>
                <h4 class="text-3xl font-bold text-gray-800">{{ $absentCount }}</h4>
                <p class="text-gray-500 font-medium">Absent Today</p>
            </div>
        </div>
    </div>
    
</div>

<!-- Table Container -->
<div class="bg-white rounded-2xl shadow-xl overflow-hidden animate-fade-in-up">
    
    @if(count($students) > 0)
    
    <!-- Desktop Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-purple-600 via-purple-500 to-indigo-600 text-white">
                    <th class="px-6 py-5 text-left font-semibold tracking-wide uppercase text-sm">
                        🔢 ID
                    </th>
                    <th class="px-6 py-5 text-left font-semibold tracking-wide uppercase text-sm">
                        👤 Name
                    </th>
                    <th class="px-6 py-5 text-left font-semibold tracking-wide uppercase text-sm">
                        📧 Email
                    </th>
                    <th class="px-6 py-5 text-left font-semibold tracking-wide uppercase text-sm">
                        📋 Status
                    </th>
                    <th class="px-6 py-5 text-center font-semibold tracking-wide uppercase text-sm">
                        ⚙️ Actions
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($students as $index => $student)
                <tr class="hover:bg-gradient-to-r hover:from-purple-50 hover:to-indigo-50 transition-all duration-300 group" 
                    style="animation: fadeIn 0.5s ease-out {{ ($index * 0.1) }}s backwards;">
                    
                    <!-- ID -->
                    <td class="px-6 py-5">
                        <span class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-4 py-1.5 rounded-full font-semibold text-sm shadow-md shadow-purple-500/30">
                            #{{ $student->id }}
                        </span>
                    </td>
                    
                    <!-- Name -->
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform duration-300">
                                {{ strtoupper(substr($student->name, 0, 1)) }}
                            </div>
                            <span class="font-semibold text-gray-800">{{ $student->name }}</span>
                        </div>
                    </td>
                    
                    <!-- Email -->
                    <td class="px-6 py-5">
                        <div class="flex items-center gap-2 text-gray-600">
                            <span>📩</span>
                            {{ $student->email }}
                        </div>
                    </td>
                    
                    <!-- Status -->
                    <td class="px-6 py-5">
                        <form action="{{ route('students.updateStatus', $student->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                class="px-4 py-2 rounded-full font-semibold text-sm cursor-pointer border-0 shadow-md transition-all duration-300 hover:scale-105
                                {{ $student->status == 'present' 
                                    ? 'bg-gradient-to-r from-emerald-500 to-green-400 text-white shadow-green-500/40' 
                                    : 'bg-gradient-to-r from-red-500 to-orange-500 text-white shadow-red-500/40' 
                                }}">
                                <option value="present" {{ $student->status == 'present' ? 'selected' : '' }}>✅ Present</option>
                                <option value="absent" {{ $student->status == 'absent' ? 'selected' : '' }}>❌ Absent</option>
                            </select>
                        </form>
                    </td>
                    
                    <!-- Actions -->
                    <td class="px-6 py-5">
                        <div class="flex items-center justify-center gap-3">
                            <!-- Edit Button -->
                            <a href="/students/{{ $student->id }}/edit" 
                               class="bg-gradient-to-r from-pink-500 to-rose-500 text-white px-5 py-2 rounded-full font-semibold shadow-md shadow-pink-500/30 hover:-translate-y-1 hover:shadow-lg hover:shadow-pink-500/40 transition-all duration-300 flex items-center gap-1">
                                <span>✏️</span> Edit
                            </a>
                            
                            <!-- Delete Button -->
                            <form action="/students/{{ $student->id }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Are you sure you want to delete this student?')"
                                        class="bg-gradient-to-r from-red-500 to-orange-500 text-white px-5 py-2 rounded-full font-semibold shadow-md shadow-red-500/30 hover:-translate-y-1 hover:shadow-lg hover:shadow-red-500/40 transition-all duration-300 flex items-center gap-1">
                                    <span>🗑️</span> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @else
    
    <!-- Empty State -->
    <div class="text-center py-16 px-6">
        <div class="text-6xl mb-4">📭</div>
        <h3 class="text-2xl font-bold text-gray-700 mb-2">No Students Found</h3>
        <p class="text-gray-500 mb-6">Start by adding your first student!</p>
        <a href="/students/create" 
           class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500 to-green-400 text-white px-8 py-3 rounded-full font-semibold shadow-lg shadow-green-500/40 hover:-translate-y-1 hover:scale-105 hover:shadow-xl transition-all duration-300">
            <span>➕</span> Add First Student
        </a>
    </div>
    
    @endif
    
</div>

@endsection