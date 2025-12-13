<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="container">
                        <h2>
                            {{ $setting->exists ? 'Edit Site Settings' : 'Create Site Settings' }}
                        </h2>

                        <form method="POST" action="{{ route('admin.settings.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>Site Title / Name</label>
                                <input
                                    type="text"
                                    name="site_title"
                                    value="{{ old('site_title', $setting->site_title) }}"
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <div class="mb-3">
                                <label>Hero Subtitle</label>
                                <textarea
                                    name="hero_subtitle"
                                    rows="2"
                                    class="w-full p-2 border rounded"
                                >{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                                <div>
                                    <label>Email</label>
                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email', $setting->email) }}"
                                        class="w-full p-2 border rounded"
                                    >
                                </div>

                                <div>
                                    <label>Years of Experience</label>
                                    <input
                                        type="number"
                                        name="years_experience"
                                        value="{{ old('years_experience', $setting->years_experience ?? 0) }}"
                                        class="w-full p-2 border rounded"
                                    >
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>LinkedIn URL</label>
                                <input
                                    type="url"
                                    name="linkedin"
                                    value="{{ old('linkedin', $setting->linkedin) }}"
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <div class="mb-3">
                                <label>GitHub URL</label>
                                <input
                                    type="url"
                                    name="github"
                                    value="{{ old('github', $setting->github) }}"
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <div class="mb-4">
                                <label>Resume URL</label>
                                <input
                                    type="url"
                                    name="resume_url"
                                    value="{{ old('resume_url', $setting->resume_url) }}"
                                    class="w-full p-2 border rounded"
                                >
                            </div>

                            <button class="cta-button">
                                {{ $setting->exists ? 'Update Settings' : 'Save Settings' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
