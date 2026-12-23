@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">

    <!-- Back Breadcrumb -->
    <div class="mb-6">
        <a href="{{route("tasks.index")}}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Tasks
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-900">Create New Task</h2>
            <p class="text-sm text-slate-500 mt-1">Fill in the details below to add a new task to your workspace.</p>
        </div>

        <div class="p-6 sm:p-8">
            @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <p class="font-semibold mb-1">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    <li>The title field is required.</li>
                </ul>
            </div>
                
            @endif

            <form action="{{route("tasks.store")}}" method="POST" class="space-y-6">
                @csrf 

                <!-- Title Input -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">Task Title <span class="text-rose-500">*</span></label>
                    <input type="text" id="title" name="title" placeholder="e.g., Deploy production server"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                </div>

                <!-- Description Textarea -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Description <span class="text-slate-400 font-normal">(Optional)</span></label>
                    <textarea id="description" name="description" rows="4" placeholder="Add notes, links, or acceptance criteria..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all"></textarea>
                </div>

                <!-- Action Buttons -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{route("tasks.index")}}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-lg shadow-indigo-600/20 transition-all active:scale-95">
                        Create Task
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
