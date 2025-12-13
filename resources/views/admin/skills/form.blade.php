<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Skill') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container">
                        <h2>
                            {{ $skill->exists ? 'Edit Skill Category' : 'Create Skill Category' }}
                        </h2>

                        <form method="POST"
                              action="{{ $skill->exists
                ? route('admin.skills.update', $skill)
                : route('admin.skills.store') }}">
                            @csrf
                            @if($skill->exists)
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label>Category</label>
                                <input
                                    type="text"
                                    name="category"
                                    value="{{ old('category', $skill->category) }}"
                                    required
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <div class="mb-4">
                                <label>Skills (comma separated)</label>
                                <input
                                    type="text"
                                    name="items"
                                    value="{{ old('items', implode(', ', $skill->items ?? [])) }}"
                                    placeholder="HTML, CSS, JavaScript"
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <button class="cta-button">
                                {{ $skill->exists ? 'Update Skill' : 'Save Skill' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
