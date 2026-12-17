const QUIZ_LENGTH = 10;
const AUTOPLAY_KEY = 'cards_autoplay';

function readAutoplay() {
    try {
        return localStorage.getItem(AUTOPLAY_KEY) !== '0';
    } catch {
        return true;
    }
}

function shuffle(items) {
    const copy = [...items];

    for (let i = copy.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [copy[i], copy[j]] = [copy[j], copy[i]];
    }

    return copy;
}

/**
 * Alpine component for a topic page: word list, flashcards and quiz.
 *
 * @param {{words: Array<{id: number, es: string, tr: string, examples: Array<{es: string, tr: string}>, learned: boolean}>, learnedUrl: string, csrf: string}} config
 */
export default (config) => ({
    tab: 'words',
    words: config.words,

    deck: [],
    cardIndex: 0,
    flipped: false,

    autoplay: readAutoplay(),
    voiceMissing: false,

    quiz: null,

    async init() {
        this.voiceMissing = !(await window.spanishVoiceAvailable());
    },

    toggleAutoplay() {
        this.autoplay = !this.autoplay;

        try {
            localStorage.setItem(AUTOPLAY_KEY, this.autoplay ? '1' : '0');
        } catch {
            // Private mode: the choice just isn't remembered.
        }

        this.speakCard();
    },

    /** Read the current card's word aloud, e.g. when it is shown and autoplay is on. */
    speakCard() {
        if (this.autoplay && this.tab === 'cards' && this.card) {
            this.speak(this.card.es);
        }
    },

    get learnedCount() {
        return this.words.filter((word) => word.learned).length;
    },

    get percent() {
        return this.words.length ? Math.round((this.learnedCount / this.words.length) * 100) : 0;
    },

    async setLearned(word, learned) {
        const previous = word.learned;
        word.learned = learned;

        try {
            const response = await fetch(config.learnedUrl.replace('__ID__', word.id), {
                method: learned ? 'PUT' : 'DELETE',
                headers: { 'X-CSRF-TOKEN': config.csrf, Accept: 'application/json' },
            });

            if (!response.ok) {
                throw new Error('Request failed');
            }

            if (previous !== learned) {
                window.dispatchEvent(new CustomEvent('learned-changed', { detail: { delta: learned ? 1 : -1 } }));
            }
        } catch {
            word.learned = previous;
        }
    },

    speak(text, rate) {
        window.speakSpanish(text, rate);
    },

    openTab(tab) {
        this.tab = tab;

        if (tab === 'cards') {
            this.startDeck();
        }

        if (tab === 'quiz') {
            this.startQuiz();
        }
    },

    startDeck() {
        const unlearned = this.words.filter((word) => !word.learned);

        this.deck = shuffle(unlearned.length ? unlearned : this.words);
        this.cardIndex = 0;
        this.flipped = false;
        this.speakCard();
    },

    get card() {
        return this.deck[this.cardIndex] ?? null;
    },

    nextCard(known) {
        if (known && this.card && !this.card.learned) {
            this.setLearned(this.card, true);
        }

        this.flipped = false;
        this.cardIndex++;
        this.speakCard();
    },

    startQuiz() {
        const questions = shuffle(this.words)
            .slice(0, QUIZ_LENGTH)
            .map((word) => {
                const wrong = shuffle(this.words.filter((other) => other.tr !== word.tr))
                    .slice(0, 3)
                    .map((other) => other.tr);

                return { word, options: shuffle([word.tr, ...wrong]), picked: null };
            });

        this.quiz = { questions, index: 0, score: 0, done: false };
    },

    get question() {
        return this.quiz ? this.quiz.questions[this.quiz.index] : null;
    },

    answer(option) {
        if (!this.question || this.question.picked !== null) {
            return;
        }

        this.question.picked = option;

        if (option === this.question.word.tr) {
            this.quiz.score++;
        }
    },

    nextQuestion() {
        if (this.quiz.index + 1 >= this.quiz.questions.length) {
            this.quiz.done = true;

            return;
        }

        this.quiz.index++;
    },
});
