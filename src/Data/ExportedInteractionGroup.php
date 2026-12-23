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
     * @param  bool  $isPopup  the player hides the group behind one button
     * @param  bool  $shouldPauseOnPopupOpen  the video pauses when a viewer opens the group
     * @param  ExportedPopupButton|null  $popupButton  null for a group that is not a popup
     * @param  list<ExportedInteraction>  $interactions
     * @param  array<array-key, mixed>  $raw
     */
    public function __construct(
        public ?string $name,
        public ?string $color,
        public ?int $sortOrder,
        public bool $isPopup,
        public bool $shouldPauseOnPopupOpen,
        public ?ExportedPopupButton $popupButton,
        public array $interactions,
        private array $raw,
    ) {}

    /**
     * @param  array<array-key, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        $p = new Payload($data);
        $popupButton = $p->nullableArray('popup_button');

        return new self(
            name: $p->nullableString('name'),
            color: $p->nullableString('color'),
            sortOrder: $p->nullableInt('sort_order'),
            isPopup: $p->bool('is_popup'),
            shouldPauseOnPopupOpen: $p->bool('should_pause_on_popup_open'),
            popupButton: $popupButton === null ? null : ExportedPopupButton::fromArray($popupButton),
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
