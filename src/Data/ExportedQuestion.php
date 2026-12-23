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
     * @param  bool|null  $enableAnswerImageZoom  null for a type other than image
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public ?string $ref,
        public int|string|null $typeValue,
        public ?QuestionType $type,
        public ?string $text,
        public float $activeAt,
        public ?int $points,
        public bool $hideFromPdfExport,
        public ?bool $enableAnswerImageZoom,
        public bool $isAiGenerated,
        public ?string $soundUrl,
        public bool $soundIsAiGenerated,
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
            hideFromPdfExport: $p->bool('hide_from_pdf_export'),
            enableAnswerImageZoom: $p->nullableBool('enable_answer_image_zoom'),
            isAiGenerated: $p->bool('is_ai_generated'),
            soundUrl: $p->nullableString('sound_url'),
            soundIsAiGenerated: $p->bool('sound_is_ai_generated'),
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
