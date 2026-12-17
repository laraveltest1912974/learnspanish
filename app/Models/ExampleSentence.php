<?php

namespace App\Models;

use App\Support\Localized;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['word_id', 'spanish', 'serbian', 'english'])]
class ExampleSentence extends Model
{
    /**
     * @return BelongsTo<Word, $this>
     */
    public function word(): BelongsTo
    {
        return $this->belongsTo(Word::class);
    }

    /**
     * The sentence in the interface language.
     */
    public function translation(): string
    {
        return Localized::pick($this->serbian, $this->english);
    }
}
