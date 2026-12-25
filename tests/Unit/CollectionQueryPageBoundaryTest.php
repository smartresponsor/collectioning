<?php

declare(strict_types=1);

namespace App\Collectioning\Tests\Unit;

use App\Collectioning\DTO\CollectionDefinitionDTO;
use App\Collectioning\DTO\CollectionFieldPolicyDTO;
use App\Collectioning\Resolver\CollectionQueryRequestResolver;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

final class CollectionQueryPageBoundaryTest extends TestCase
{
    public function testNonPositivePageAndLimitStayOnTheFirstSingleItemPage(): void
    {
        $definition = new CollectionDefinitionDTO(\stdClass::class, [
            new CollectionFieldPolicyDTO('name', true, true, true),
        ], 25, 100);
        $resolver = new CollectionQueryRequestResolver();

        foreach ([
            ['page' => 0, 'limit' => 0],
            ['page' => -4, 'limit' => -10],
        ] as $query) {
            $resolved = $resolver->resolve(Request::create('/items', 'GET', $query), $definition);

            self::assertSame(1, $resolved->page->number);
            self::assertSame(1, $resolved->page->size);
            self::assertSame(0, $resolved->page->offset());
        }

        $capped = $resolver->resolve(Request::create('/items', 'GET', [
            'page' => 3,
            'limit' => 5000,
        ]), $definition);

        self::assertSame(3, $capped->page->number);
        self::assertSame(100, $capped->page->size);
        self::assertSame(200, $capped->page->offset());
    }
}
