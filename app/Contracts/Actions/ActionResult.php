<?php

declare(strict_types=1);

namespace App\Contracts\Actions;

/**
 * @template T
 */
final readonly class ActionResult
{
    /**
     * @param  ?array<array-key, string>  $errors
     * @param  ?T  $data
     */
    public function __construct(
        public ?array $errors = null,
        /**
         * @var ?T $data
         */
        public mixed $data = null,
    ) {}

}
