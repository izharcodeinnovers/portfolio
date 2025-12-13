<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Skills') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container">
                        <h2>Skills</h2>

                        <a href="{{ route('admin.skills.create') }}"
                           class="cta-button mb-4 inline-block">
                            Add Skill Category
                        </a>

                        <table class="w-full border mt-4">
                            <thead>
                            <tr class="border-b text-left">
                                <th>Category</th>
                                <th>Skills</th>
                                <th width="160">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($skills as $skill)
                                <tr class="border-b">
                                    <td>{{ $skill->category }}</td>
                                    <td>{{ implode(', ', $skill->items ?? []) }}</td>
                                    <td>
                                        <a href="{{ route('admin.skills.edit', $skill) }}">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.skills.destroy', $skill) }}"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Delete this skill?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">No skills added yet.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
