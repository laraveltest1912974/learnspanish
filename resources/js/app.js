import Alpine from 'alpinejs';
import topicPage from './topic-page';

window.Alpine = Alpine;

/**
 * The best Spanish voice the browser has: an installed (local) one first, else any es voice.
 * Returns null when the device has no Spanish voice at all.
 */
const findSpanishVoice = () => {
    const voices = window.speechSynthesis.getVoices().filter((voice) => voice.lang.toLowerCase().replace('_', '-').startsWith('es'));

    return voices.find((voice) => voice.localService) ?? voices[0] ?? null;
};

/**
 * Resolves once the browser has loaded its voices (Chrome loads them asynchronously).
 */
const voicesReady = () => new Promise((resolve) => {
    if (window.speechSynthesis.getVoices().length > 0) {
        resolve();

        return;
    }

    const done = () => resolve();

    window.speechSynthesis.addEventListener('voiceschanged', done, { once: true });
    setTimeout(done, 1500);
});

/**
 * Whether the device can read Spanish aloud. Resolves to false (and the page can show a hint)
 * when speech synthesis or a Spanish voice is missing.
 */
window.spanishVoiceAvailable = async () => {
    if (!('speechSynthesis' in window)) {
        return false;
    }

    await voicesReady();

    return findSpanishVoice() !== null;
};

/**
 * Read a Spanish text aloud with the browser's built-in voice.
 * Stress marks (U+0301) are removed because they confuse speech engines.
 */
window.speakSpanish = async (text, rate = 0.9) => {
    if (!('speechSynthesis' in window)) {
        return;
    }

    await voicesReady();

    const utterance = new SpeechSynthesisUtterance(text.replace(/́/g, ''));
    const voice = findSpanishVoice();

    utterance.lang = 'es-ES';
    utterance.rate = rate;

    if (voice) {
        utterance.voice = voice;
    }

    window.speechSynthesis.cancel();
    // Chrome drops an utterance queued in the same tick as cancel(), so wait a moment.
    setTimeout(() => window.speechSynthesis.speak(utterance), 60);
};

Alpine.data('topicPage', topicPage);

Alpine.start();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
