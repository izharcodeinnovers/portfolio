<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="container">
                        <h2>Testimonials</h2>

                        <a href="{{ route('admin.testimonials.create') }}"
                           class="cta-button mb-4 inline-block">
                            Add Testimonial
                        </a>

                        <table class="w-full border mt-4">
                            <thead>
                            <tr class="border-b text-left">
                                <th>Message</th>
                                <th>Author</th>
                                <th>Role</th>
                                <th width="160">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($testimonials as $testimonial)
                                <tr class="border-b">
                                    <td>{{ Str::limit($testimonial->text, 60) }}</td>
                                    <td>{{ $testimonial->author }}</td>
                                    <td>{{ $testimonial->role }}</td>
                                    <td>
                                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              action="{{ route('admin.testimonials.destroy', $testimonial) }}"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Delete this testimonial?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No testimonials added yet.</td>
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

