<?php

namespace Tests\Unit\Support;

use App\Support\StoryMarkupParser;
use PHPUnit\Framework\TestCase;

class StoryMarkupParserTest extends TestCase
{
    public function test_words_get_translations_and_everything_between_stays_plain(): void
    {
        $tokens = (new StoryMarkupParser)->parse("Mamá{mama} en{u} cocinas{kuhinje|cocina}.\n\n¡Sí{da}!");

        $this->assertSame([
            ['t' => 'Mamá', 'sr' => 'mama'],
            ['t' => ' '],
            ['t' => 'en', 'sr' => 'u'],
            ['t' => ' '],
            ['t' => 'cocinas', 'sr' => 'kuhinje', 'lemma' => 'cocina'],
            ['t' => ".\n\n¡"],
            ['t' => 'Sí', 'sr' => 'da'],
            ['t' => '!'],
        ], $tokens);
    }

    public function test_vocabulary_words_are_linked_by_dictionary_form_or_by_the_word_itself(): void
    {
        $wordIds = ['cocina' => 7, 'tetera' => 9];

        $tokens = (new StoryMarkupParser)->parse('cocinas{kuhinje|cocina} Tetera{čajnik} mesa{sto}', $wordIds);

        $this->assertSame(7, $tokens[0]['word_id']);
        $this->assertSame(9, $tokens[2]['word_id']);
        $this->assertArrayNotHasKey('word_id', $tokens[4]);
    }

    public function test_quotes_and_dashes_around_a_word_are_not_part_of_it(): void
    {
        $tokens = (new StoryMarkupParser)->parse('«Hola{zdravo}» — alguien{neko}');

        $this->assertSame(['«', 'Hola', '» — ', 'alguien'], array_column($tokens, 't'));
    }

    public function test_normalize_ignores_case_and_a_leading_article_but_keeps_accents(): void
    {
        $this->assertSame('lavadora', StoryMarkupParser::normalize(' La Lavadora '));
        $this->assertSame('casa', StoryMarkupParser::normalize('una casa'));
        $this->assertSame('está', StoryMarkupParser::normalize('Está'));
        $this->assertNotSame(StoryMarkupParser::normalize('esta'), StoryMarkupParser::normalize('está'));
        $this->assertSame('lavadora de platos', StoryMarkupParser::normalize('la lavadora de platos'));
    }
}
