<?php

declare(strict_types=1);

namespace App\Data\Jobs;

readonly class JobTermsData
{
    /**
     * @param  list<int>  $requiredSkillIds
     * @param  list<int>  $optionalSkillIds
     * @param  list<int>  $accommodationIds
     */
    public function __construct(
        public ?string $salaryNote,
        public ?string $deadlineAt,
        public array $requiredSkillIds,
        public array $optionalSkillIds,
        public array $accommodationIds,
    ) {}
}
