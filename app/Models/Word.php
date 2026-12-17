<?php

namespace App\Models;

use App\Support\Localized;
use Database\Factories\WordFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['topic_id', 'spanish', 'serbian', 'english', 'position'])]
class Word extends Model
{
    /** @use HasFactory<WordFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Topic, $this>
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * @return HasMany<ExampleSentence, $this>
     */
    public function exampleSentences(): HasMany
    {
        return $this->hasMany(ExampleSentence::class);
    }

    /**
     * Users who have marked this word as learned.
     *
     * @return BelongsToMany<User, $this>
     */
    public function learners(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /**
     * Meaning of the word in the interface language.
     */
    public function translation(): string
    {
        return Localized::pick($this->serbian, $this->english);
    }
}
