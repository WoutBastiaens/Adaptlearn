<x-layouts.app>
    <div class="space-y-8">
        <section class="rounded-3xl bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-10 text-white shadow-lg">
            <div class="max-w-3xl">
                <p class="text-sm font-medium uppercase tracking-wider text-blue-100">Welcome to AdaptLearn</p>
                <h1 class="mt-3 text-4xl font-bold leading-tight">
                    Study smarter with AI-generated summaries, quizzes, and feedback.
                </h1>
                <p class="mt-4 text-sm leading-6 text-blue-100">
                    Create study sessions, practice with generated questions, and discover weak topics through adaptive feedback.
                </p>

                <div class="mt-6 flex gap-3">
                    <a
                        href="{{ route('study-sessions.create') }}"
                        class="rounded-xl bg-white px-5 py-3 text-sm font-semibold text-blue-700 shadow-sm transition hover:bg-blue-50"
                    >
                        Start a New Session
                    </a>
                </div>
            </div>
        </section>

        <section class="grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Total Sessions</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">{{ $totalSessions }}</p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Generated</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">{{ $generatedSessions }}</p>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm text-slate-500">Completed</p>
                <p class="mt-3 text-4xl font-bold text-slate-900">{{ $completedSessions }}</p>
            </div>
        </section>

        <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Recent Study Sessions</h2>
                    <p class="mt-1 text-sm text-slate-500">Your latest generated and completed sessions.</p>
                </div>
            </div>

            @if ($studySessions->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center">
                    <p class="text-slate-600">No study sessions yet.</p>
                    <a
                        href="{{ route('study-sessions.create') }}"
                        class="mt-4 inline-block rounded-xl bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                    >
                        Create your first session
                    </a>
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($studySessions as $session)
                        <a
                            href="{{ route('study-sessions.show', $session) }}"
                            class="block rounded-2xl border border-slate-200 p-5 transition hover:border-blue-300 hover:bg-blue-50"
                        >
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-semibold text-slate-900">{{ $session->title }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Explanation level: {{ ucfirst($session->explanation_level) }}
                                    </p>
                                </div>

                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                    {{ ucfirst($session->status) }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
