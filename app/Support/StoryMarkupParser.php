<?php

namespace App\Support;

class StoryMarkupParser
{
    /**
     * Turn story markup into a list of tokens.
     *
     * Markup: every Spanish word is followed by its Serbian translation in braces,
     * optionally with the dictionary form after a pipe: "cocinas{kuhinje|la cocina}".
     * Everything else (spaces, punctuation, line breaks) is kept as plain text.
     *
     * @param  array<string, int>  $wordIdsByLemma  normalized dictionary form => word id
     * @return list<array{t: string, sr?: string, lemma?: string, word_id?: int}>
     */
    public function parse(string $markup, array $wordIdsByLemma = []): array
    {
        $tokens = [];
        $offset = 0;

        preg_match_all('/([\p{L}\p{M}\-]+)\{([^}]*)\}/u', $markup, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);

        foreach ($matches as $match) {
            [$fullMatch, $position] = $match[0];

            if ($position > $offset) {
                $tokens[] = ['t' => substr($markup, $offset, $position - $offset)];
            }

            $text = $match[1][0];
            [$translation, $lemma] = array_pad(explode('|', $match[2][0], 2), 2, null);
            $lemma = $lemma !== null ? trim($lemma) : null;

            $token = ['t' => $text, 'sr' => trim($translation)];

            if ($lemma !== null && $lemma !== '') {
                $token['lemma'] = $lemma;
            }

            $wordId = $wordIdsByLemma[self::normalize($lemma ?: $text)] ?? null;

            if ($wordId !== null) {
                $token['word_id'] = $wordId;
            }

            $tokens[] = $token;
            $offset = $position + strlen($fullMatch);
        }

        if ($offset < strlen($markup)) {
            $tokens[] = ['t' => substr($markup, $offset)];
        }

        return $tokens;
    }

    /**
     * Lowercase a Spanish word and drop a leading article ("la casa" -> "casa"), so a story form
     * can be matched with its dictionary entry. Written accents are kept: "esta" and "está" differ.
     */
    public static function normalize(string $text): string
    {
        $lowered = mb_strtolower(trim($text));

        return (string) preg_replace('/^(el|la|los|las|un|una)\s+/u', '', $lowered);
    }
}
