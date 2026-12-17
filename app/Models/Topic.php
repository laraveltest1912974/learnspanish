<?php

namespace App\Models;

use App\Support\Localized;
use Database\Factories\TopicFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['slug', 'name_es', 'name_sr', 'name_en', 'description', 'description_en', 'thumbnail', 'position', 'content_hash'])]
class Topic extends Model
{
    /** @use HasFactory<TopicFactory> */
    use HasFactory;

    /**
     * @return HasMany<Word, $this>
     */
    public function words(): HasMany
    {
        return $this->hasMany(Word::class)->orderBy('position');
    }

    /**
     * @return HasOne<Story, $this>
     */
    public function story(): HasOne
    {
        return $this->hasOne(Story::class);
    }

    /**
     * Topic name in the interface language.
     */
    public function localizedName(): string
    {
        return Localized::pick($this->name_sr, $this->name_en);
    }

    /**
     * Topic description in the interface language.
     */
    public function localizedDescription(): string
    {
        return Localized::pick($this->description, $this->description_en);
    }

    /**
     * Load the total and the learned word counts for the given user.
     *
     * @param  Builder<Topic>  $query
     */
    #[Scope]
    protected function withProgressFor(Builder $query, User $user): void
    {
        $query->withCount([
            'words',
            'words as learned_words_count' => fn (Builder $words) => $words->whereHas(
                'learners',
                fn (Builder $learners) => $learners->whereKey($user->getKey()),
            ),
        ]);
    }

    /**
     * Share of learned words in percent. Requires the withProgressFor scope.
     */
    public function progressPercent(): int
    {
        $total = (int) $this->words_count;

        return $total > 0 ? (int) round($this->learned_words_count / $total * 100) : 0;
    }
}
