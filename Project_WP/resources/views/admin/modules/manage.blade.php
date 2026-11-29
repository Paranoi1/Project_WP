<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>


</body>
    <div class="max-w-4xl mx-auto p-6">

        <h1 class="text-2xl font-bold mb-2">
            Edit / Delete Modules
        </h1>

        <h2 class="text-lg text-gray-600 mb-6">
            Course: {{ $course->crs_title }}
        </h2>

        {{-- Success message --}}
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Error message --}}
        @if (session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @forelse ($course->modules as $module)

            <div class="border rounded-lg p-4 mb-4">

                {{-- Edit module --}}
                <form
                    method="POST"
                    action="{{ route('admin.classes.modules.update', [
                        $course->crs_ID,
                        $module->mod_ID
                    ]) }}"
                >
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="block font-semibold mb-2">
                            Module {{ $module->mod_ID }}
                        </label>

                        <input
                            type="text"
                            name="mod_title"
                            value="{{ $module->mod_title }}"
                            maxlength="30"
                            required
                            class="w-full border rounded p-2"
                        >

                        @error('mod_title')
                            <p class="text-red-600 mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button
                        type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                    >
                        Save Changes
                    </button>
                </form>

                {{-- Delete module --}}
                <form
                    method="POST"
                    action="{{ route('admin.classes.modules.destroy', [
                        $course->crs_ID,
                        $module->mod_ID
                    ]) }}"
                    onsubmit="return confirm('Are you sure you want to delete this module?')"
                    class="mt-3"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700"
                    >
                        Delete Module
                    </button>
                </form>

            </div>

        @empty
            <p>This course doesn't have any modules yet.</p>
        @endforelse

        <a href="{{ route('admin.classes.modules.index', $course->crs_ID) }}">
            Back to Modules
        </a>

    </div>
</body>
