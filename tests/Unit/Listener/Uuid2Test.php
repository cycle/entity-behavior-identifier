<?php

declare(strict_types=1);

namespace Cycle\ORM\Entity\Behavior\Identifier\Tests\Unit\Listener;

use Cycle\ORM\Entity\Behavior\Event\Mapper\Command\OnCreate;
use Cycle\ORM\Entity\Behavior\Identifier\Listener\Uuid2;
use Cycle\ORM\Entity\Behavior\Identifier\Tests\Fixtures\Uuid\AllUuid;
use Cycle\ORM\Heap\Node;
use Cycle\ORM\Heap\State;
use Cycle\ORM\SchemaInterface;
use Cycle\Testing\ORM\Memory;
use Ramsey\Identifier\Uuid\DceDomain;
use Ramsey\Identifier\Uuid\UuidV2;
use Testo\Assert;
use Testo\Lifecycle\AfterTest;
use Testo\Test;

#[Test]
final class Uuid2Test
{
    public function usesDefaultLocalDomain(): void
    {
        Uuid2::setDefaults(DceDomain::Group, 7, null, null);
        $event = self::event();

        (new Uuid2('uuid2'))($event);

        Assert::same($event->state->getData()['uuid2']->getLocalDomain(), DceDomain::Group);
    }

    public function nullDefaultLocalDomainFallsBackToPerson(): void
    {
        Uuid2::setDefaults(DceDomain::Group, 7, null, null);
        Uuid2::setDefaults(null, 7, null, null);
        $event = self::event();

        (new Uuid2('uuid2'))($event);

        $uuid = $event->state->getData()['uuid2'];
        Assert::instanceOf($uuid, UuidV2::class);
        Assert::same($uuid->getLocalDomain(), DceDomain::Person);
        Assert::same($uuid->getLocalIdentifier(), 7);
    }

    #[AfterTest]
    protected function resetDefaults(): void
    {
        Uuid2::setDefaults(DceDomain::Person, null, null, null);
    }

    private static function event(): OnCreate
    {
        $orm = Memory::orm([
            'uuid' => [
                SchemaInterface::ENTITY => AllUuid::class,
                SchemaInterface::DATABASE => 'default',
                SchemaInterface::TABLE => 'uuids',
                SchemaInterface::PRIMARY_KEY => 'uuid2',
                SchemaInterface::COLUMNS => ['uuid2'],
                SchemaInterface::SCHEMA => [],
                SchemaInterface::RELATIONS => [],
            ],
        ]);

        return new OnCreate(
            'uuid',
            $orm->getMapper('uuid'),
            new AllUuid(),
            new Node(Node::NEW, [], 'uuid'),
            new State(Node::NEW, []),
            $orm->getSource('uuid'),
            new \DateTimeImmutable(),
        );
    }
}
