@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">

        <!-- Back Breadcrumb -->
        <div class="mb-6">
            <a href="{{ route('tasks.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-900 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Tasks
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Edit Task</h2>
                    <p class="text-sm text-slate-500 mt-1">Update task information or change its completion status.</p>
                </div>
                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-semibold">Editing Mode</span>
            </div>

            <div class="p-6 sm:p-8">
                <!-- Validation Errors Box yahan lagayein -->

                <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Title Input -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">Task Title <span
                                class="text-rose-500">*</span></label>
                        <input type="text" id="title" name="title"
                            value="{{ old('title', $task->title) }}"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">
                    </div>

                    <!-- Description Textarea -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-slate-50/50 text-slate-900 text-sm focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition-all">{{ old('description', $task->description) }}</textarea>
                    </div>

                    <!-- Modern Toggle Switch for Completion Status -->
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Mark as Completed</p>
                            <p class="text-xs text-slate-500 mt-0.5">Toggle this switch if you have finished working on this task.</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <!-- Is checkbox mein checked condition khud lagayein -->
                            <input type="checkbox" name="is_completed" value="1" class="sr-only peer" {{old('is_completed', $task->is_completed) ? 'checked' : ''}}>
                            <div
                                class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500">
                            </div>
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                        <a href="{{ route('tasks.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-sm font-semibold transition-colors">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-lg shadow-indigo-600/20 transition-all active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
