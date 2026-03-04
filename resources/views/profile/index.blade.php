@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto space-y-8">
        <h1 class="text-3xl font-bold">Profile Settings</h1>

        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="p-8">
                <h2 class="text-xl font-bold mb-6">General Information</h2>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="flex items-center gap-6 mb-6">
                        <div
                            class="relative w-24 h-24 rounded-full overflow-hidden border-4 border-gray-100 dark:border-gray-700 shadow-sm">
                            @if($user->profile_image)
                                <img src="{{ Storage::url($user->profile_image) }}" alt="Profile Image"
                                    class="w-full h-full object-cover relative z-10" id="preview-image">
                            @else
                                <div
                                    class="w-full h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-4xl text-gray-400">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <img src="" class="w-full h-full object-cover hidden absolute inset-0 z-10" id="preview-image">
                            @endif
                            <label for="profile_image"
                                class="absolute inset-0 bg-black/50 text-white flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity cursor-pointer z-20">
                                <i class="fa-solid fa-camera text-xl"></i>
                            </label>
                            <input type="file" name="profile_image" id="profile_image" class="hidden" accept="image/*"
                                onchange="previewImage(event)">
                        </div>
                        <div>
                            <p class="font-medium">Profile Image</p>
                            <p class="text-xs text-gray-500">JPG, PNG or GIF. Max size of 2MB.</p>
                            <label for="profile_image"
                                class="mt-2 inline-block px-4 py-2 bg-gray-100 dark:bg-gray-700 text-sm font-medium rounded-lg cursor-pointer hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                Change Photo
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Name</label>
                            <input type="text" name="name" value="{{ $user->name }}" required
                                class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary focus:ring-primary dark:bg-gray-700 px-4 py-3 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email (Cannot be
                                changed)</label>
                            <input type="email" value="{{ $user->email }}" disabled
                                class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm bg-gray-100 dark:bg-gray-800 dark:border-gray-700 px-4 py-3 sm:text-sm text-gray-500 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4">
                        <button type="submit"
                            class="bg-primary hover:bg-primary/90 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-100 dark:border-gray-700">
            <div class="p-8">
                <h2 class="text-xl font-bold mb-6">Update Password</h2>

                <form action="{{ route('profile.password') }}" method="POST" class="space-y-6 max-w-lg">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Current Password</label>
                        <input type="password" name="current_password" required
                            class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary focus:ring-primary dark:bg-gray-700 px-4 py-3 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">New Password</label>
                        <input type="password" name="password" required
                            class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary focus:ring-primary dark:bg-gray-700 px-4 py-3 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm New
                            Password</label>
                        <input type="password" name="password_confirmation" required
                            class="mt-1 block w-full rounded-xl border-gray-300 dark:border-gray-600 shadow-sm focus:border-primary focus:ring-primary dark:bg-gray-700 px-4 py-3 sm:text-sm">
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="bg-gray-800 dark:bg-gray-700 hover:bg-black dark:hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function previewImage(event) {
                var input = event.target;
                var reader = new FileReader();
                reader.onload = function () {
                    var dataURL = reader.result;
                    var output = document.getElementById('preview-image');
                    output.src = dataURL;
                    output.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        </script>
    @endpush
@endsection