<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Projects') }}
        </h2>
    </x-slot>

    <div class="mb-6">
        <a href="{{ route('admin.projects.create') }}" class="inline-block bg-gray-600 hover:bg-green-700 text-black px-6 py-3 rounded-lg font-medium transition shadow-sm">
            + Add Product
        </a>
    </div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Projects</h2>

                    @if($projects->isEmpty())
                        <div class="text-center py-12 bg-gray-50 rounded-lg">
                            <p class="text-gray-500">No projects yet</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($projects as $project)
                                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded">
                                            Order: {{ $project->order }}
                                        </div>
                                    </div>

                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        {{ $project->title }}
                                    </h3>

                                    <p class="text-sm text-gray-600 mb-4">
                                        <span class="font-medium">Role:</span> {{ $project->role }}
                                    </p>

                                    <div class="flex gap-2 pt-4 border-t border-gray-100">
                                        <a href="{{ route('admin.projects.edit', $project) }}" class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-2 rounded font-medium text-sm transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="flex-1">
                                            @csrf @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this project?')" class="w-full bg-red-100 hover:bg-red-200 text-red-700 px-3 py-2 rounded font-medium text-sm transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
