<?php declare(strict_types=1);

namespace Hihaho\Sdk\Input\Interactions;

use Hihaho\Sdk\Enums\InteractionType;
use Hihaho\Sdk\Input\Fields;

final readonly class SoundInteraction extends InteractionInput
{
    /**
     * @param  float|null  $soundStartOffset  the second in the sound file where playback starts; the sound plays from there for the length of the interaction
     */
    public function __construct(
        public float $startTime,
        public float $endTime,
        public ?string $title = null,
        public ?bool $shouldFadeVolume = null,
        public ?string $soundUrl = null,
        public ?bool $enableSound = null,
        ?string $ref = null,
        ?AdaptiveCondition $adaptiveCondition = null,
        ?AdaptiveCompareCondition $adaptiveCompareCondition = null,
        ?bool $isAiGenerated = null,
        public ?float $soundStartOffset = null,
    ) {
        parent::__construct($ref, $adaptiveCondition, $adaptiveCompareCondition, $isAiGenerated);
    }

    public function type(): InteractionType
    {
        return InteractionType::Sound;
    }

    public function toArray(): array
    {
        return Fields::build([
            'type' => $this->type()->value,
            'start_time' => $this->startTime,
            'end_time' => $this->endTime,
            'title' => $this->title,
            'should_fade_volume' => $this->shouldFadeVolume,
            'sound_url' => $this->soundUrl,
            'should_enable_sound' => $this->enableSound,
            'sound_start_offset' => $this->soundStartOffset,
        ], [

            $this->sharedFields(),
        ]);
    }
}
