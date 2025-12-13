<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Project') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.projects.update', $project) }}" method="POST">
                        @csrf @method('PUT')
                        <div style="margin-bottom:0.75rem">
                            <label>Title</label><br>
                            <input name="title" value="{{ old('title', $project->title) }}" required style="width:100%;padding:0.5rem">
                        </div>

                        <div style="margin-bottom:0.75rem">
                            <label>Role</label><br>
                            <input name="role" value="{{ old('role', $project->role) }}" style="width:100%;padding:0.5rem">
                        </div>

                        <div style="margin-bottom:0.75rem">
                            <label>Description</label><br>
                            <textarea name="description" style="width:100%;padding:0.5rem" rows="4">{{ old('description', $project->description) }}</textarea>
                        </div>

                        <div style="margin-bottom:0.75rem">
                            <label>Results</label><br>
                            <textarea name="results" style="width:100%;padding:0.5rem" rows="2">{{ old('results', $project->results) }}</textarea>
                        </div>

                        <div style="margin-bottom:0.75rem">
                            <label>Technologies (comma separated)</label><br>
                            <input name="technologies" value="{{ old('technologies', implode(', ', $project->technologies ?? [])) }}" placeholder="React, Node.js, AWS" style="width:100%;padding:0.5rem">
                        </div>

                        <div style="margin-bottom:0.75rem">
                            <label>Emoji</label><br>
                            <input name="emoji" value="{{ old('emoji', $project->emoji) }}" style="padding:0.5rem">
                        </div>

                        <div style="margin-bottom:0.75rem">
                            <label>Order</label><br>
                            <input type="number" name="order" value="{{ old('order', $project->order) }}" style="padding:0.5rem">
                        </div>

                        <button class="cta-button" type="submit">Update Project</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
