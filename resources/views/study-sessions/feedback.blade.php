<x-layouts.app>
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-medium uppercase tracking-wide text-blue-600">Quiz Feedback</p>
                <h1 class="mt-2 text-3xl font-bold text-slate-900">Results for {{ $studySession->title }}</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Review your score, feedback, and weak topics below.
                </p>
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
            >
                Back to Dashboard
            </a>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Score</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">
                    {{ $quizAttempt->score }} / {{ $totalQuestions }}
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Status</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">
                    {{ ucfirst($studySession->status) }}
                </p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Explanation Level</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">
                    {{ ucfirst($studySession->explanation_level) }}
                </p>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Question Feedback</h2>

            <div class="mt-4 space-y-4">
                @foreach ($feedbackItems as $item)
                    <div class="rounded-2xl border p-5 {{ $item['result'] === 'correct' ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50' }}">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="font-semibold text-slate-900">{{ $item['question'] }}</h3>
                                <p class="mt-2 text-sm {{ $item['result'] === 'correct' ? 'text-green-700' : 'text-red-700' }}">
                                    {{ $item['message'] }}
                                </p>
                            </div>

                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item['result'] === 'correct' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ ucfirst($item['result']) }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold text-slate-900">Weak Topics</h2>

            @if (empty($quizAttempt->weak_topics))
                <p class="mt-3 text-sm text-slate-600">
                    No weak topics detected. Great work.
                </p>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($quizAttempt->weak_topics as $topic)
                        <li class="rounded-2xl bg-slate-50 p-4 text-sm text-slate-700">
                            {{ $topic }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flex justify-end gap-3">
            <a
                href="{{ route('study-sessions.show', $studySession) }}"
                class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
            >
                Review Session
            </a>

            <a
                href="{{ route('study-sessions.create') }}"
                class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700"
            >
                Start New Session
            </a>
        </div>
    </div>
</x-layouts.app>
