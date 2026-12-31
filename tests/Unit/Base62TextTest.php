<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Encoder\Unit;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use TinyBlocks\Encoder\Internal\Base62Text;

final class Base62TextTest extends TestCase
{
    public function testConstructorThenCannotBeReachedThroughAnyPublicPath(): void
    {
        /** @Given a surface that only has static methods */
        $surface = new ReflectionClass(Base62Text::class);

        /** @When its constructor is invoked by reflection, the only way to reach it at all */
        $surface->getConstructor()?->invoke($surface->newInstanceWithoutConstructor());

        /** @Then it is private, so no public path can do the same */
        self::assertTrue($surface->getConstructor()?->isPrivate());
    }
}
