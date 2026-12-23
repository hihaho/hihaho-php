<?php declare(strict_types=1);

namespace Hihaho\Sdk\Data;

use Hihaho\Sdk\Enums\QuestionType;
use Hihaho\Sdk\Support\Payload;

/**
 * A question in a video export. The export has more fields than this class types; read the others from
 * `raw()`.
 */
final readonly class ExportedQuestion
{
    /**
     * @param  int|string|null  $typeValue  raw value; `$type` is null when the SDK does not know it yet
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public ?string $ref,
        public int|string|null $typeValue,
        public ?QuestionType $type,
        public ?string $text,
        public float $activeAt,
        public ?int $points,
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
            type: $p->enum('type', QuestionType::class),
            text: $p->nullableString('text'),
            activeAt: $p->float('active_at'),
            points: $p->nullableInt('points'),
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
