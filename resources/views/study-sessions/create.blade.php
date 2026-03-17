<x-layouts.app>
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <p class="text-sm font-medium uppercase tracking-wide text-blue-600">New Study Session</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Generate an adaptive study session</h1>
            <p class="mt-2 text-sm text-slate-600">
                Paste your study material and choose how detailed the explanations should be.
            </p>
        </div>

        <form method="POST" action="{{ route('study-sessions.store') }}" class="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
            @csrf

            <div>
                <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Session Title</label>
                <input
                    name="title"
                    id="title"
                    type="text"
                    value="{{ old('title') }}"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                    placeholder="e.g. Introduction to Artificial Intelligence"
                >
                @error('title')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="source_text" class="mb-2 block text-sm font-medium text-slate-700">Study Material</label>
                <textarea
                    name="source_text"
                    id="source_text"
                    rows="12"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                    placeholder="Paste your study material here..."
                >{{ old('source_text') }}</textarea>
                @error('source_text')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="explanation_level" class="mb-2 block text-sm font-medium text-slate-700">Explanation Level</label>
                <select
                    name="explanation_level"
                    id="explanation_level"
                    class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
                >
                    <option value="simple" @selected(old('explanation_level') === 'simple')>Simple</option>
                    <option value="normal" @selected(old('explanation_level', 'normal') === 'normal')>Normal</option>
                    <option value="detailed" @selected(old('explanation_level') === 'detailed')>Detailed</option>
                </select>
                <p class="mt-2 text-xs text-slate-500">
                    Simple = easier explanations, Normal = balanced, Detailed = more in-depth explanation.
                </p>
                @error('explanation_level')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('dashboard') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    Generate Study Session
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
