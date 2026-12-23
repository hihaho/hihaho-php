<?php declare(strict_types=1);

namespace Hihaho\Sdk\Input\Questions;

use Hihaho\Sdk\Enums\QuestionType;
use InvalidArgumentException;

/**
 * A multiple-response question: several answers can be picked.
 */
final readonly class MultipleResponseQuestion extends QuestionInput
{
    /**
     * @param  non-empty-list<Answer>  $answers  at most 20
     */
    public function __construct(
        float $activeAt,
        public array $answers,
        ?string $text = null,
        QuestionSettings $settings = new QuestionSettings(),
        ?string $ref = null,
        ?bool $isAiGenerated = null,
    ) {
        if ($answers === []) {
            throw new InvalidArgumentException('This question type needs at least one answer.');
        }

        if (count($answers) > 20) {
            throw new InvalidArgumentException('A question can have at most 20 answers.');
        }

        parent::__construct($activeAt, $text, $settings, $ref, $isAiGenerated);
    }

    public function type(): QuestionType
    {
        return QuestionType::MultipleResponse;
    }

    protected function typeFields(): array
    {
        return [
            'answers' => array_map(fn (Answer $answer): array => $answer->toArray(), $this->answers),
        ];
    }
}
