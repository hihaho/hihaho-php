<?php declare(strict_types=1);

namespace Hihaho\Sdk\Data;

use Hihaho\Sdk\Enums\InteractionType;
use Hihaho\Sdk\Support\Payload;

/**
 * An interaction in a video export. The export has more fields than this class types; read the others
 * from `raw()`.
 */
final readonly class ExportedInteraction
{
    /**
     * @param  int|string|null  $typeValue  raw value; `$type` is null when the SDK does not know it yet
     * @param  bool|null  $soundIsAiGenerated  whether the sound is AI speech; null for a type without sound
     * @param  float|null  $soundStartOffset  the second in the sound file where playback starts; null for a type other than sound
     * @param  int|null  $paddingLeft  null when the interaction uses its standard padding, or has no left padding
     * @param  int|null  $paddingRight  null when the interaction uses its standard padding, or has no right padding
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public ?string $ref,
        public int|string|null $typeValue,
        public ?InteractionType $type,
        public ?string $title,
        public ?string $text,
        public float $startTime,
        public ?float $endTime,
        public bool $isAiGenerated,
        public ?string $soundUrl,
        public ?bool $soundIsAiGenerated,
        public ?float $soundStartOffset,
        public ?int $paddingLeft,
        public ?int $paddingRight,
        private array $raw,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $p = new Payload($data);

        return new self(
            ref: $p->nullableString('ref'),
            typeValue: $p->scalar('type'),
            type: $p->enum('type', InteractionType::class),
            title: $p->nullableString('title'),
            text: $p->nullableString('text'),
            startTime: $p->float('start_time'),
            endTime: $p->nullableFloat('end_time'),
            isAiGenerated: $p->bool('is_ai_generated'),
            soundUrl: $p->nullableString('sound_url'),
            soundIsAiGenerated: $p->nullableBool('sound_is_ai_generated'),
            soundStartOffset: $p->nullableFloat('sound_start_offset'),
            paddingLeft: $p->object('style')->nullableInt('padding_left'),
            paddingRight: $p->object('style')->nullableInt('padding_right'),
            raw: $data,
        );
    }

    /**
     * The response exactly as the API sent it, including fields this class does not type.
     *
     * @return array<array-key, mixed>
     */
    public function raw(): array
    {
        return $this->raw;
    }
}
