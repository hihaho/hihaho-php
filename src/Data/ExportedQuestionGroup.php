<?php declare(strict_types=1);

namespace Hihaho\Sdk\Data;

use Hihaho\Sdk\Support\Payload;

/**
 * A question set in a video export.
 */
final readonly class ExportedQuestionGroup
{
    /**
     * @param  string|null  $color  a hex color; null when the set has no color of its own
     * @param  list<string>  $questionRefs  the `ref` of each question in the set, in order
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public ?string $ref,
        public ?string $name,
        public float $time,
        public ?int $sortOrder,
        public bool $showOverview,
        public ?string $color,
        public array $questionRefs,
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
            name: $p->nullableString('name'),
            time: $p->float('time'),
            sortOrder: $p->nullableInt('sort_order'),
            showOverview: $p->bool('show_overview'),
            color: $p->nullableString('color'),
            questionRefs: $p->strings('question_refs'),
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
