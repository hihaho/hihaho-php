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
        public ?string $soundUrl,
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
            soundUrl: $p->nullableString('sound_url'),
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
