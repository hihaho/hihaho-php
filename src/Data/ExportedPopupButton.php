<?php declare(strict_types=1);

namespace Hihaho\Sdk\Data;

use Hihaho\Sdk\Enums\PopupButtonLabel;
use Hihaho\Sdk\Support\Payload;

/**
 * The button that opens a popup interaction group.
 */
final readonly class ExportedPopupButton
{
    /**
     * @param  int|string|null  $labelTypeValue  raw value; `$labelType` is null when the SDK does not know it yet
     * @param  string|null  $left  a percentage, for example `12.50%`
     * @param  string|null  $top  a percentage, for example `12.50%`
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public int|string|null $labelTypeValue,
        public ?PopupButtonLabel $labelType,
        public ?string $labelText,
        public ?string $left,
        public ?string $top,
        private array $raw,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $p = new Payload($data);

        return new self(
            labelTypeValue: $p->scalar('labelType'),
            labelType: $p->enum('labelType', PopupButtonLabel::class),
            labelText: $p->nullableString('labelText'),
            left: $p->nullableString('left'),
            top: $p->nullableString('top'),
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
