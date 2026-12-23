<?php declare(strict_types=1);

namespace Hihaho\Sdk\Data;

use Hihaho\Sdk\Support\Payload;

/**
 * An interaction group in a video export, with its interactions.
 */
final readonly class ExportedInteractionGroup
{
    /**
     * @param  string|null  $color  a hex color
     * @param  list<ExportedInteraction>  $interactions
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public ?string $name,
        public ?string $color,
        public ?int $sortOrder,
        public array $interactions,
        private array $raw,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $p = new Payload($data);

        return new self(
            name: $p->nullableString('name'),
            color: $p->nullableString('color'),
            sortOrder: $p->nullableInt('sort_order'),
            interactions: $p->list('interactions', ExportedInteraction::fromArray(...)),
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
