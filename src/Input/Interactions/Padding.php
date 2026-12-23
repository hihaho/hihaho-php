<?php declare(strict_types=1);

namespace Hihaho\Sdk\Input\Interactions;

use Hihaho\Sdk\Enums\AlignItems;

/**
 * Empty space around the text. Only text, pause and video link interactions take `left` and `right`;
 * without them, the player uses the standard padding of the interaction type.
 */
final readonly class Padding
{
    /**
     * @param  float|null  $top  0 to 200
     * @param  float|null  $bottom  0 to 200
     * @param  int|null  $left  0 to 200
     * @param  int|null  $right  0 to 200
     */
    public function __construct(
        public ?float $top = null,
        public ?float $bottom = null,
        public ?AlignItems $alignItems = null,
        public ?int $left = null,
        public ?int $right = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['style' => [
            'padding_top' => $this->top,
            'padding_bottom' => $this->bottom,
            'padding_left' => $this->left,
            'padding_right' => $this->right,
            'align_items' => $this->alignItems?->value,
        ]];
    }
}
