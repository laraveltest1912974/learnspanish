<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm">
            <a href="{{ route('topics.index') }}" class="text-stone-500 hover:text-stone-900">{{ __('Topics') }}</a>
            <span class="text-stone-400">/</span>
            <h1 class="font-semibold text-stone-900">{{ $topic->localizedName() }}</h1>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto" x-data="topicPage(@js($pageConfig))">
        <!-- Topic header -->
        <div class="flex flex-col sm:flex-row sm:items-center gap-5 mb-6">
            <img src="{{ asset($topic->thumbnail) }}" alt="{{ $topic->localizedName() }}" class="w-full sm:w-52 aspect-[16/10] object-cover rounded-2xl shadow-sm">

            <div class="flex-1 min-w-0">
                <h2 class="text-3xl font-bold text-stone-900" lang="es">{{ $topic->name_es }}</h2>
                <p class="text-stone-500 mt-1">{{ $topic->localizedName() }} · {{ $topic->localizedDescription() }}</p>

                <div class="mt-4 max-w-md">
                    <div class="h-2.5 rounded-full bg-stone-200 overflow-hidden">
                        <div class="h-full rounded-full bg-green-600 transition-all duration-300" :style="`width: ${percent}%`"></div>
                    </div>
                    <div class="mt-1.5 flex justify-between text-xs text-stone-500">
                        <span>{{ __('Learned') }} <span x-text="learnedCount"></span> {{ __('of') }} <span x-text="words.length"></span> {{ __('words') }}</span>
                        <span x-text="`${percent}%`"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex gap-1 border-b border-stone-200 mb-6 overflow-x-auto overflow-y-hidden">
            @foreach (['words' => __('Words'), 'cards' => __('Flashcards'), 'quiz' => __('Quiz')] as $tabKey => $tabLabel)
                <button type="button" @click="openTab('{{ $tabKey }}')"
                    class="px-4 py-2.5 text-sm font-medium border-b-2 whitespace-nowrap transition-colors"
                    :class="tab === '{{ $tabKey }}' ? 'border-brand-600 text-brand-ink' : 'border-transparent text-stone-500 hover:text-stone-800'">
                    {{ $tabLabel }}
                </button>
            @endforeach

            @if ($topic->story)
                <a href="{{ route('stories.show', $topic->story) }}"
                    class="px-4 py-2.5 text-sm font-medium border-b-2 border-transparent text-stone-500 hover:text-stone-800 whitespace-nowrap">
                    {{ __('Story') }} →
                </a>
            @endif
        </div>

        <!-- Words -->
        <div x-show="tab === 'words'" class="bg-surface rounded-2xl ring-1 ring-stone-200/70 divide-y divide-stone-100">
            <template x-for="word in words" :key="word.id">
                <div class="flex items-start gap-4 px-4 sm:px-5 py-3.5">
                    <button type="button" @click="setLearned(word, !word.learned)"
                        class="mt-0.5 w-6 h-6 shrink-0 rounded-full border-2 flex items-center justify-center transition-colors"
                        :class="word.learned ? 'bg-green-600 border-green-600 text-white' : 'border-stone-300 text-transparent hover:border-green-600'"
                        :aria-pressed="word.learned" :title="word.learned ? @js(__('Learned — click to undo')) : @js(__('Mark as learned'))">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>

                    <div class="w-40 sm:w-52 shrink-0">
                        <div class="text-lg font-semibold text-stone-900" lang="es" x-text="word.es"></div>
                        <div class="text-sm text-stone-500" x-text="word.tr"></div>
                    </div>

                    <div class="flex-1 min-w-0 hidden sm:block">
                        <template x-for="example in word.examples" :key="example.es">
                            <div>
                                <div class="text-stone-800" lang="es" x-text="example.es"></div>
                                <div class="text-sm text-stone-500" x-text="example.tr"></div>
                            </div>
                        </template>
                    </div>

                    <button type="button" @click="speak(word.es)" class="shrink-0 text-stone-400 hover:text-brand-600" title="{{ __('Listen to pronunciation') }}">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.1 4.9a10 10 0 010 14.2M16.3 7.7a6 6 0 010 8.6M6.5 8.5l4.4-3.7a.6.6 0 011 .5v13.4a.6.6 0 01-1 .5l-4.4-3.7H4a1 1 0 01-1-1v-5a1 1 0 011-1h2.5z" />
                        </svg>
                    </button>
                </div>
            </template>
        </div>

        <!-- Flashcards -->
        <div x-show="tab === 'cards'" x-cloak class="max-w-xl mx-auto">
            <template x-if="card">
                <div>
                    <div x-show="voiceMissing" x-cloak class="mb-3 rounded-xl bg-amber-50 ring-1 ring-amber-200 px-4 py-3 text-sm text-amber-900">
                        {{ __('This device has no Spanish voice, so pronunciation may stay silent. Install a Spanish voice in the system settings (text-to-speech) or try Chrome or Edge.') }}
                    </div>

                    <div class="flex items-center justify-between gap-3 mb-3">
                        <div class="text-sm text-stone-500">
                            {{ __('Card') }} <span x-text="cardIndex + 1"></span> {{ __('of') }} <span x-text="deck.length"></span>
                        </div>

                        <button type="button" @click="toggleAutoplay()" role="switch" :aria-checked="autoplay"
                            class="flex items-center gap-2 text-sm text-stone-600 hover:text-stone-900">
                            <span class="relative inline-flex h-5 w-9 items-center rounded-full transition" :class="autoplay ? 'bg-brand-600' : 'bg-stone-300'">
                                <span class="inline-block h-4 w-4 rounded-full bg-surface shadow transition" :class="autoplay ? 'translate-x-4' : 'translate-x-0.5'"></span>
                            </span>
                            {{ __('Play sound automatically') }}
                        </button>
                    </div>

                    <button type="button" @click="flipped = !flipped"
                        class="w-full min-h-64 bg-surface rounded-3xl ring-1 ring-stone-200/70 shadow-sm px-6 py-10 flex flex-col items-center justify-center text-center hover:shadow-md transition">
                        <span class="text-4xl font-bold text-stone-900" lang="es" x-text="card.es"></span>

                        <span x-show="!flipped" class="mt-4 text-sm text-stone-400">{{ __('Click for translation') }}</span>

                        <span x-show="flipped" class="mt-4 block">
                            <span class="block text-xl text-brand-ink font-semibold" x-text="card.tr"></span>
                            <template x-for="example in card.examples" :key="example.es">
                                <span class="block mt-4">
                                    <span class="block text-stone-800" lang="es" x-text="example.es"></span>
                                    <span class="block text-sm text-stone-500" x-text="example.tr"></span>
                                </span>
                            </template>
                        </span>
                    </button>

                    <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
                        <button type="button" @click="speak(card.es)" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.1 4.9a10 10 0 010 14.2M16.3 7.7a6 6 0 010 8.6M6.5 8.5l4.4-3.7a.6.6 0 011 .5v13.4a.6.6 0 01-1 .5l-4.4-3.7H4a1 1 0 01-1-1v-5a1 1 0 011-1h2.5z" />
                            </svg>
                            {{ __('Pronunciation') }}
                        </button>
                        <button type="button" @click="speak(card.es, 0.55)" class="px-4 py-2.5 rounded-xl bg-surface ring-1 ring-stone-200 text-sm font-medium text-stone-700 hover:bg-stone-50">
                            {{ __('Slowly') }}
                        </button>
                        <button type="button" x-show="flipped && card.examples.length" x-cloak @click="speak(card.examples[0].es)" class="px-4 py-2.5 rounded-xl bg-surface ring-1 ring-stone-200 text-sm font-medium text-stone-700 hover:bg-stone-50">
                            {{ __('Sentence') }}
                        </button>
                        <button type="button" @click="nextCard(false)" class="px-4 py-2.5 rounded-xl bg-surface ring-1 ring-stone-200 text-sm font-medium text-stone-700 hover:bg-stone-50">
                            {{ __("Don't know yet") }}
                        </button>
                        <button type="button" @click="nextCard(true)" class="px-4 py-2.5 rounded-xl bg-green-600 text-sm font-semibold text-white hover:bg-green-700">
                            {{ __('I know it') }} ✓
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="!card">
                <div class="bg-surface rounded-3xl ring-1 ring-stone-200/70 px-6 py-12 text-center">
                    <div class="text-xl font-semibold text-stone-900">{{ __('End of deck') }}</div>
                    <p class="text-sm text-stone-500 mt-1">
                        {{ __('Learned') }} <span x-text="learnedCount"></span> {{ __('of') }} <span x-text="words.length"></span> {{ __('words') }}.
                    </p>
                    <button type="button" @click="startDeck()" class="mt-5 px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                        {{ __('New round') }}
                    </button>
                </div>
            </template>
        </div>

        <!-- Quiz -->
        <div x-show="tab === 'quiz'" x-cloak class="max-w-xl mx-auto">
            <template x-if="quiz && !quiz.done && question">
                <div class="bg-surface rounded-3xl ring-1 ring-stone-200/70 px-6 py-8">
                    <div class="flex justify-between text-sm text-stone-500 mb-5">
                        <span>{{ __('Question') }} <span x-text="quiz.index + 1"></span> {{ __('of') }} <span x-text="quiz.questions.length"></span></span>
                        <span>{{ __('Correct') }}: <span x-text="quiz.score"></span></span>
                    </div>

                    <div class="text-center text-sm text-stone-500">{{ __('What does this mean?') }}</div>
                    <div class="text-center text-4xl font-bold text-stone-900 mt-1 mb-6" lang="es" x-text="question.word.es"></div>

                    <div class="grid gap-2.5">
                        <template x-for="option in question.options" :key="option">
                            <button type="button" @click="answer(option)"
                                class="w-full text-left px-4 py-3 rounded-xl ring-1 text-stone-800 transition-colors"
                                :class="{
                                    'ring-stone-200 hover:bg-stone-50': question.picked === null,
                                    'ring-green-600 bg-ok-soft font-semibold': question.picked !== null && option === question.word.tr,
                                    'ring-brand-500 bg-brand-soft': question.picked === option && option !== question.word.tr,
                                    'ring-stone-200 opacity-60': question.picked !== null && option !== question.word.tr && question.picked !== option,
                                }"
                                x-text="option"></button>
                        </template>
                    </div>

                    <div class="mt-5 flex justify-end" x-show="question.picked !== null">
                        <button type="button" @click="nextQuestion()" class="px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                            {{ __('Next') }} →
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="quiz && quiz.done">
                <div class="bg-surface rounded-3xl ring-1 ring-stone-200/70 px-6 py-12 text-center">
                    <div class="text-sm text-stone-500">{{ __('Result') }}</div>
                    <div class="text-5xl font-bold text-stone-900 mt-1">
                        <span x-text="quiz.score"></span> / <span x-text="quiz.questions.length"></span>
                    </div>
                    <button type="button" @click="startQuiz()" class="mt-6 px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                        {{ __('New quiz') }}
                    </button>
                </div>
            </template>
        </div>
    </div>
</x-app-layout>
