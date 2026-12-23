<?php declare(strict_types=1);

namespace Hihaho\Sdk\Data;

use Hihaho\Sdk\Enums\SubtitleType;
use Hihaho\Sdk\Support\Payload;

/**
 * A subtitle track in a video export.
 */
final readonly class ExportedSubtitle
{
    /**
     * @param  int|string|null  $typeValue  raw value; `$type` is null when the SDK does not know it yet
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public string $title,
        public string $language,
        public string $content,
        public int|string|null $typeValue,
        public ?SubtitleType $type,
        public int $delayMs,
        public bool $isRtl,
        public bool $isDefault,
        public bool $isAiGenerated,
        private array $raw,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $p = new Payload($data);

        return new self(
            title: $p->string('title'),
            language: $p->string('language'),
            content: $p->string('content'),
            typeValue: $p->scalar('type'),
            type: $p->enum('type', SubtitleType::class),
            delayMs: $p->int('delay'),
            isRtl: $p->bool('is_rtl'),
            isDefault: $p->bool('is_default'),
            isAiGenerated: $p->bool('is_ai_generated'),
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
