<?php

declare(strict_types=1);

namespace App\GraphQL\Directives;

use Nuwave\Lighthouse\Schema\Directives\BaseDirective;

class SchemaRootDirective extends BaseDirective
{
    public static function definition(): string
    {
        return /** @lang GraphQL */ <<<'GRAPHQL'
"""
Marks a base root operation type (Query / Mutation) in the root schema file.

Model files in graphql/schemas/ add their own root fields
via `extend type Query` / `extend type Mutation`.
"""
directive @schemaRoot on OBJECT
GRAPHQL;
    }
}
