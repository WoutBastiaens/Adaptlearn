<x-layouts.app>
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $studySession->title }}</h1>
                <p class="mt-1 text-sm text-gray-600">
                    Explanation level: {{ ucfirst($studySession->explanation_level) }}
                </p>
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="rounded-xl border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
            >
                Back to Dashboard
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
                <h2 class="text-xl font-semibold text-gray-900">Summary</h2>
                <p class="mt-3 leading-7 text-gray-700">{{ $studySession->summary }}</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">Key Concepts</h2>
                <div class="mt-4 space-y-4">
                    @foreach ($studySession->key_concepts ?? [] as $concept)
                        <div class="rounded-xl bg-gray-50 p-4">
                            <h3 class="font-semibold text-gray-900">{{ $concept['title'] ?? '' }}</h3>
                            <p class="mt-1 text-sm text-gray-700">{{ $concept['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-900">Study Plan</h2>
                <ol class="mt-4 space-y-3">
                    @foreach ($studySession->study_plan ?? [] as $step)
                        <li class="rounded-xl bg-gray-50 p-4 text-sm text-gray-700">
                            {{ $loop->iteration }}. {{ $step }}
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
                <h2 class="text-xl font-semibold text-gray-900">Practice Questions</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($studySession->practice_questions ?? [] as $question)
                        <div class="rounded-xl bg-gray-50 p-4 text-sm text-gray-700">
                            {{ $question }}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('study-sessions.submit', $studySession) }}" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            @csrf

            <h2 class="text-xl font-semibold text-gray-900">Multiple Choice Quiz</h2>
            <p class="mt-1 text-sm text-gray-600">
                Answer the questions below to receive feedback and identify weak topics.
            </p>

            <div class="mt-6 space-y-6">
                @foreach ($studySession->multiple_choice_questions ?? [] as $index => $mcq)
                    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
                        <p class="font-medium text-gray-900">
                            {{ $index + 1 }}. {{ $mcq['question'] ?? '' }}
                        </p>

                        <div class="mt-4 space-y-3">
                            @foreach (($mcq['options'] ?? []) as $option)
                                <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-gray-200 bg-white px-4 py-3 hover:border-blue-400">
                                    <input
                                        type="radio"
                                        name="answers[{{ $index }}]"
                                        value="{{ $option }}"
                                        class="h-4 w-4 border-gray-300 text-blue-600 focus:ring-blue-500"
                                        required
                                    >
                                    <span class="text-sm text-gray-700">{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex justify-end">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
                >
                    Submit Quiz
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
