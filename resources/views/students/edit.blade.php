@extends('layouts.master')

@section('content')

<!-- Back Button -->
<a href="/students" 
   class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-3 rounded-full font-semibold shadow-lg shadow-purple-500/40 hover:-translate-y-1 hover:scale-105 hover:shadow-xl transition-all duration-300 mb-6">
    <span>⬅️</span> Back to Students
</a>

<!-- Error Summary Box -->
@if($errors->any())
<div class="bg-gradient-to-r from-red-500 to-orange-500 text-white p-6 rounded-2xl mb-6 shadow-xl shadow-red-500/30 animate-fade-in-down max-w-xl mx-auto">
    <div class="flex items-center gap-3 mb-4">
        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center text-2xl">
            ❌
        </div>
        <div>
            <h3 class="text-xl font-bold">Oops! Something went wrong</h3>
            <p class="opacity-90">Please fix the following errors:</p>
        </div>
    </div>
    <ul class="space-y-2 ml-4">
        @foreach($errors->all() as $error)
        <li class="flex items-center gap-2">
            <span class="w-2 h-2 bg-white rounded-full"></span>
            {{ $error }}
        </li>
        @endforeach
    </ul>
</div>
@endif

<!-- Form Container -->
<div class="max-w-xl mx-auto animate-fade-in-up">
    
    <!-- Form Card -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
        
        <!-- Header -->
        <div class="bg-gradient-to-r from-pink-500 to-rose-500 text-white p-8 text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>
            <div class="text-5xl mb-3">✏️</div>
            <h2 class="text-3xl font-bold tracking-wide drop-shadow-md relative z-10">
                Edit Student
            </h2>
            <p class="mt-2 opacity-90 relative z-10">Update the details below</p>
        </div>
        
        <!-- Student Info Card -->
        <div class="mx-6 -mt-6 relative z-10">
            <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-2xl p-5 shadow-xl flex items-center gap-4 border border-purple-100">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-purple-500/40">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-gray-800 text-xl">{{ $student->name }}</h4>
                    <p class="text-gray-500 flex items-center gap-1">
                        <span>📧</span> {{ $student->email }}
                    </p>
                </div>
                <div>
                    <span class="px-4 py-2 rounded-full text-sm font-semibold shadow-md
                        {{ $student->status == 'present' 
                            ? 'bg-gradient-to-r from-emerald-500 to-green-400 text-white shadow-green-500/30' 
                            : 'bg-gradient-to-r from-red-500 to-orange-500 text-white shadow-red-500/30' }}">
                        {{ $student->status == 'present' ? '✅ Present' : '❌ Absent' }}
                    </span>
                </div>
            </div>
        </div>
        
        <!-- Form Body -->
        <div class="p-8 pt-6">
            <form action="/students/{{ $student->id }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Name Field -->
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-gray-700 font-semibold text-lg">
                        <span>👤</span> Student Name
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $student->name) }}"
                               placeholder="Enter student name"
                               class="w-full px-5 py-4 bg-gray-50 border-2 rounded-xl text-gray-700 font-medium transition-all duration-300 focus:ring-4 focus:bg-white outline-none
                               {{ $errors->has('name') 
                                   ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' 
                                   : 'border-gray-200 focus:border-pink-500 focus:ring-pink-500/20' 
                               }}">
                        @if($errors->has('name'))
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-red-500 text-xl">
                            ⚠️
                        </div>
                        @endif
                    </div>
                    @error('name')
                    <div class="flex items-center gap-2 text-red-500 text-sm bg-red-50 px-4 py-2 rounded-lg border border-red-200 animate-fade-in">
                        <span>🚫</span>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>
                
                <!-- Email Field -->
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-gray-700 font-semibold text-lg">
                        <span>📧</span> Email Address
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="email" 
                               name="email" 
                               value="{{ old('email', $student->email) }}"
                               placeholder="Enter email address"
                               class="w-full px-5 py-4 bg-gray-50 border-2 rounded-xl text-gray-700 font-medium transition-all duration-300 focus:ring-4 focus:bg-white outline-none
                               {{ $errors->has('email') 
                                   ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' 
                                   : 'border-gray-200 focus:border-pink-500 focus:ring-pink-500/20' 
                               }}">
                        @if($errors->has('email'))
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 text-red-500 text-xl">
                            ⚠️
                        </div>
                        @endif
                    </div>
                    @error('email')
                    <div class="flex items-center gap-2 text-red-500 text-sm bg-red-50 px-4 py-2 rounded-lg border border-red-200 animate-fade-in">
                        <span>🚫</span>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>
                
                <!-- Status Field -->
                <div class="space-y-2">
                    <label class="flex items-center gap-2 text-gray-700 font-semibold text-lg">
                        <span>📋</span> Attendance Status
                        <span class="text-red-500">*</span>
                    </label>
                    
                    <!-- Radio Button Cards -->
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Present Option -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="status" value="present" class="peer hidden" 
                                   {{ old('status', $student->status) == 'present' ? 'checked' : '' }}>
                            <div class="p-5 rounded-xl border-2 text-center transition-all duration-300 
                                {{ $errors->has('status') ? 'border-red-300' : 'border-gray-200' }}
                                peer-checked:border-emerald-500 peer-checked:bg-gradient-to-r peer-checked:from-emerald-500 peer-checked:to-green-400 peer-checked:text-white 
                                hover:border-emerald-300 hover:shadow-lg group-hover:scale-[1.02]">
                                <span class="text-3xl block mb-2">✅</span>
                                <span class="font-bold text-lg">Present</span>
                                <p class="text-sm opacity-70 mt-1">Student is in class</p>
                            </div>
                        </label>
                        
                        <!-- Absent Option -->
                        <label class="cursor-pointer group">
                            <input type="radio" name="status" value="absent" class="peer hidden"
                                   {{ old('status', $student->status) == 'absent' ? 'checked' : '' }}>
                            <div class="p-5 rounded-xl border-2 text-center transition-all duration-300 
                                {{ $errors->has('status') ? 'border-red-300' : 'border-gray-200' }}
                                peer-checked:border-red-500 peer-checked:bg-gradient-to-r peer-checked:from-red-500 peer-checked:to-orange-500 peer-checked:text-white 
                                hover:border-red-300 hover:shadow-lg group-hover:scale-[1.02]">
                                <span class="text-3xl block mb-2">❌</span>
                                <span class="font-bold text-lg">Absent</span>
                                <p class="text-sm opacity-70 mt-1">Student is not in class</p>
                            </div>
                        </label>
                    </div>
                    
                    @error('status')
                    <div class="flex items-center gap-2 text-red-500 text-sm bg-red-50 px-4 py-2 rounded-lg border border-red-200 animate-fade-in">
                        <span>🚫</span>
                        <span>{{ $message }}</span>
                    </div>
                    @enderror
                </div>
                
                <!-- Divider -->
                <div class="border-t border-gray-200 pt-6">
                    <p class="text-gray-400 text-sm text-center mb-4">
                        <span class="text-red-500">*</span> All fields are required
                    </p>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-pink-500 to-rose-500 text-white py-4 rounded-xl font-bold text-lg shadow-lg shadow-pink-500/40 hover:-translate-y-1 hover:shadow-xl hover:shadow-pink-500/50 transition-all duration-300 flex items-center justify-center gap-2 group">
                    <span class="group-hover:scale-125 transition-transform duration-300">💾</span> 
                    Update Student
                </button>
                
                <!-- Cancel Button -->
                <a href="/students" 
                   class="w-full bg-gray-100 text-gray-600 py-4 rounded-xl font-bold text-lg hover:bg-gray-200 transition-all duration-300 flex items-center justify-center gap-2">
                    <span>🚫</span> Cancel
                </a>
                
            </form>
        </div>
        
    </div>
    
    <!-- Delete Card -->
    <div class="mt-6 bg-red-50 border-2 border-red-200 rounded-2xl p-6">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-gradient-to-r from-red-500 to-orange-500 rounded-xl flex items-center justify-center text-xl text-white shadow-lg shadow-red-500/30">
                ⚠️
            </div>
            <div class="flex-1">
                <h4 class="font-bold text-red-700">Danger Zone</h4>
                <p class="text-red-600 text-sm">Delete this student permanently</p>
            </div>
            <form action="/students/{{ $student->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        onclick="return confirm('⚠️ Are you sure you want to delete this student? This action cannot be undone!')"
                        class="bg-gradient-to-r from-red-500 to-orange-500 text-white px-6 py-3 rounded-xl font-semibold shadow-md shadow-red-500/30 hover:-translate-y-1 hover:shadow-lg transition-all duration-300 flex items-center gap-2">
                    <span>🗑️</span> Delete Student
                </button>
            </form>
        </div>
    </div>
    
</div>

@endsection