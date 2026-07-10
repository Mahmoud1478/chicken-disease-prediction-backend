<?php

declare(strict_types=1);

namespace Lib\API\DOC\Attributes;

use Attribute;
use Lib\API\DOC\Contracts\BaseField;
use Lib\API\DOC\Contracts\Response;

#[Attribute]
readonly class Doc
{
    /**
     * @param  array<string, string>  $headers
     */
    public function __construct(
        public string $group = 'general',
        public int $version = 1,
        public ?BaseField $query = null,
        public array $headers = [],
        public null|BaseField|string $body = null,
        public ?Response $response = null,
        public ?string $description = null,
    ) {}

}
