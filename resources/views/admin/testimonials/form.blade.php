<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Testimonials') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="container">
                        <h2>
                            {{ $testimonial->exists ? 'Edit Testimonial' : 'Create Testimonial' }}
                        </h2>

                        <form method="POST"
                              action="{{ $testimonial->exists
                ? route('admin.testimonials.update', $testimonial)
                : route('admin.testimonials.store') }}">
                            @csrf
                            @if($testimonial->exists)
                                @method('PUT')
                            @endif

                            <div class="mb-3">
                                <label>Testimonial Message</label>
                                <textarea
                                    name="text"
                                    rows="4"
                                    required
                                    class="w-full p-2 border rounded"
                                >{{ old('text', $testimonial->text) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>Author Name</label>
                                <input
                                    type="text"
                                    name="author"
                                    value="{{ old('author', $testimonial->author) }}"
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <div class="mb-4">
                                <label>Author Role / Company</label>
                                <input
                                    type="text"
                                    name="role"
                                    value="{{ old('role', $testimonial->role) }}"
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <button class="cta-button">
                                {{ $testimonial->exists ? 'Update Testimonial' : 'Save Testimonial' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
