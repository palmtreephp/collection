<?php

declare(strict_types=1);

namespace Palmtree\Collection\Test;

use function Palmtree\Collection\c;

use Palmtree\Collection\Collection;
use PHPUnit\Framework\TestCase;

class CollectionTest extends TestCase
{
    public function testAdd(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection([$obj1]);
        $collection->add($obj2);

        $this->assertSame($obj2, $collection->last());
        $this->assertSame($obj1, $collection->get(0));
        $this->assertSame($obj2, $collection->get(1));
    }

    public function testSet(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1]);
        $collection->set('bar', $obj2);

        $this->assertSame($obj2, $collection->get('bar'));
    }

    public function testGet(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2]);

        $this->assertSame($obj1, $collection->get('foo'));
        $this->assertSame($obj2, $collection->get('bar'));
    }

    public function testKey(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2]);

        $this->assertSame('foo', $collection->key($obj1));
        $this->assertSame('bar', $collection->key($obj2));
    }

    public function testRemoveElement(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection([$obj1, $obj2]);

        $result = $collection->removeElement($obj1);

        $this->assertTrue($result);
        $this->assertFalse($collection->contains($obj1));
        $this->assertTrue($collection->contains($obj2));

        $result = $collection->removeElement(new \stdClass());
        $this->assertFalse($result);
    }

    public function testRemove(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2]);

        $removed = $collection->remove('foo');

        $this->assertFalse($collection->contains($obj1));
        $this->assertTrue($collection->contains($obj2));
        $this->assertSame($removed, $obj1);
    }

    public function testRemoveThrowsOnMissingKey(): void
    {
        $this->expectException(\OutOfBoundsException::class);

        (new Collection(['foo' => 'bar']))->remove('baz');
    }

    public function testRemoveReturnsNullValue(): void
    {
        $collection = new Collection(['foo' => null, 'bar' => 'baz']);

        $this->assertNull($collection->remove('foo'));
        $this->assertFalse($collection->containsKey('foo'));
    }

    public function testArrayAccessUnsetMissingKeyIsNoop(): void
    {
        $collection = new Collection(['foo' => 'bar']);

        unset($collection['baz']);

        $this->assertSame(['foo' => 'bar'], $collection->toArray());
    }

    public function testKeys(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2]);

        $this->assertSame(['foo', 'bar'], $collection->keys()->toArray());
    }

    public function testValues(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2]);

        $this->assertSame([$obj1, $obj2], $collection->values()->toArray());
    }

    public function testFirstKey(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2]);

        $this->assertSame('foo', $collection->firstKey());

        $collection->clear();

        $this->assertNull($collection->firstKey());
    }

    public function testLastKey(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();
        $obj3 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2, 'baz' => $obj3]);

        $this->assertSame('baz', $collection->lastKey());

        $collection->clear();

        $this->assertNull($collection->lastKey());
    }

    public function testFirst(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection([$obj1, $obj2]);

        $this->assertSame($obj1, $collection->first());

        $collection->clear();

        $this->assertNull($collection->first());
    }

    public function testLast(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();
        $obj3 = new \stdClass();

        $collection = new Collection([$obj1, $obj2, $obj3]);

        $this->assertSame($obj3, $collection->last());

        $collection->clear();

        $this->assertNull($collection->last());
    }

    public function testEach(): void
    {
        $collection = new Collection([2, 4, 8, 16]);

        /** @var Collection<int, int> $newCollection */
        $newCollection = new Collection();

        $collection->each(static function (int $value) use ($newCollection): void {
            $newCollection->add($value * 2);
        });

        $this->assertSame([4, 8, 16, 32], $newCollection->toArray());

        $collection = new Collection(['foo' => 'bar', 'baz' => 'qux']);

        $keys = ['foo', 'baz'];

        $collection->each(function ($_, $key, $loopIndex) use ($keys): void {
            $this->assertSame($keys[$loopIndex], $key);
        });
    }

    public function testBreakingFromEach(): void
    {
        $collection = new Collection([2, 4, 8, 16]);
        $newCollection = new Collection();
        $collection->each(static function ($value) use ($newCollection) {
            if ($value === 8) {
                return false;
            }

            $newCollection->add($value * 2);
        });

        $this->assertSame([4, 8], $newCollection->toArray());
    }

    public function testFind(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();
        $obj3 = new \stdClass();

        $obj1->foo = 'noop';
        $obj2->foo = 'bar';
        $obj3->foo = 'bar';

        $collection = new Collection([$obj1, $obj2, $obj3]);

        $this->assertSame($obj2, $collection->find(static fn ($o) => $o->foo === 'bar'));
        $this->assertNull($collection->find(static fn ($o) => $o->foo === 'qux'));
    }

    public function testFindKey(): void
    {
        $collection = new Collection(['a' => 1, 'b' => 2, 'c' => 3]);

        $this->assertSame('b', $collection->findKey(static fn (int $v) => $v > 1));
        $this->assertNull($collection->findKey(static fn (int $v) => $v > 3));
    }

    public function testFilter(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();
        $obj3 = new \stdClass();

        $obj1->foo = 'noop';
        $obj2->foo = 'bar';
        $obj3->foo = 'bar';

        $collection = (new Collection([$obj1, $obj2, $obj3]))->filter(static fn ($o) => $o->foo === 'bar');

        $this->assertFalse($collection->contains($obj1));
        $this->assertTrue($collection->contains($obj2));
        $this->assertTrue($collection->contains($obj3));
    }

    public function testFilterWithNoCallback(): void
    {
        $collection = new Collection([true, false, true, null]);

        $this->assertSame([0 => true, 2 => true], $collection->filter()->toArray());
    }

    public function testMap(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();
        $obj3 = new \stdClass();

        $obj1->foo = 'noop';
        $obj2->foo = 'bar';
        $obj3->foo = 'bar';

        $collection = (new Collection([$obj1, $obj2, $obj3]))->map(static fn ($o) => $o->foo);

        $this->assertSame(['noop', 'bar', 'bar'], $collection->toArray());
    }

    public function testReduce(): void
    {
        $collection = new Collection([10, 20, 30]);

        $this->assertSame(60, $collection->reduce(static fn ($val, $acc) => $val + $acc));
    }

    public function testReducePassesKey(): void
    {
        $collection = new Collection(['a' => 1, 'b' => 2]);

        $this->assertSame('a1b2', $collection->reduce(static fn (string $carry, int $value, string $key) => $carry . $key . $value, ''));
    }

    public function testContains(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection([$obj1, $obj2]);

        $this->assertTrue($collection->contains($obj1));
        $this->assertTrue($collection->contains($obj2));
    }

    public function testContainsKey(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection(['foo' => $obj1, 'bar' => $obj2]);

        $this->assertTrue($collection->containsKey('foo'));
        $this->assertTrue($collection->containsKey('bar'));

        $collection = new Collection(['foo' => null, 'bar' => null]);
        $this->assertTrue($collection->containsKey('foo'));
        $this->assertTrue($collection->containsKey('bar'));
    }

    public function testClearAndIsEmpty(): void
    {
        $collection = new Collection(['foo', 'bar']);

        $collection->clear();

        $this->assertTrue($collection->isEmpty());
    }

    public function testCount(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertCount(3, $collection);

        $collection->removeElement('bar');

        $this->assertCount(2, $collection);
    }

    public function testSome(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertTrue($collection->some(static fn ($v) => $v === 'bar'));
        $this->assertFalse($collection->some(static fn ($v) => $v === 'qux'));
    }

    public function testEvery(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertTrue($collection->every(static fn ($v) => $v !== 'qux'));
        $this->assertFalse($collection->every(static fn ($v) => $v === 'qux'));
    }

    public function testSort(): void
    {
        $collection = new Collection([3, 1, 2, 9, 7]);

        $sorted = $collection->sort()->values();

        $this->assertNotSame($collection, $sorted);

        $this->assertSame([1, 2, 3, 7, 9], $sorted->toArray());
    }

    public function testSortWithStringKeys(): void
    {
        $collection = new Collection(['foo' => 3, 'bar' => 1, 'baz' => 2]);

        $sorted = $collection->sort();

        $this->assertSame(['bar' => 1, 'baz' => 2, 'foo' => 3], $sorted->toArray());
    }

    public function testUSort(): void
    {
        $collection = new Collection([3, 1, 2, 9, 7]);

        $sorted = $collection->usort(static fn ($a, $b) => $b <=> $a)->values();

        $this->assertSame([9, 7, 3, 2, 1], $sorted->toArray());
    }

    public function testUSortWithStringKeys(): void
    {
        $collection = new Collection(['foo' => 3, 'bar' => 1, 'baz' => 2]);

        $sorted = $collection->usort(static fn ($a, $b) => $a <=> $b);

        $this->assertSame(['bar' => 1, 'baz' => 2, 'foo' => 3], $sorted->toArray());
    }

    public function testKSort(): void
    {
        $collection = new Collection([
            'b' => 'foo',
            'a' => 'bar',
            'd' => 'baz',
            'c' => 'qux',
        ]);

        $sorted = $collection->ksort();

        $this->assertSame(['a', 'b', 'c', 'd'], $sorted->keys()->toArray());
    }

    public function testIsList(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);
        $this->assertTrue($collection->isList());

        $collection = new Collection(['foo' => 'bar', 'baz' => 'qux']);
        $this->assertFalse($collection->isList());

        $collection = new Collection([0 => 'foo', 2 => 'bar']);
        $this->assertFalse($collection->isList());

        $collection = new Collection([1 => 'foo', 2 => 'bar']);
        $this->assertFalse($collection->isList());
    }

    public function testArrayAccess(): void
    {
        /** @var Collection<string, string> $collection */
        $collection = new Collection();
        $collection['foo'] = 'bar';
        $collection['baz'] = 'qux';

        $this->assertSame(['foo' => 'bar', 'baz' => 'qux'], $collection->toArray());

        $this->assertTrue($collection->containsKey('foo'));

        unset($collection['foo']);

        $this->assertFalse($collection->containsKey('foo'));

        $this->assertSame('qux', $collection['baz']);

        /** @var Collection<int, string> $collection */
        $collection = new Collection();
        $collection[] = 'foo';
        $collection[] = 'bar';

        $this->assertSame(['foo', 'bar'], $collection->toArray());
    }

    public function testIterator(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertSame(['foo', 'bar', 'baz'], iterator_to_array($collection));
    }

    public function testCreate(): void
    {
        $collection = Collection::create(['foo' => 'bar']);

        $this->assertInstanceOf(Collection::class, $collection);
        $this->assertSame(['foo' => 'bar'], $collection->toArray());
    }

    public function testToList(): void
    {
        $collection = new Collection(['a' => 'foo', 'b' => 'bar']);

        $this->assertSame(['foo', 'bar'], $collection->toList());
        $this->assertSame(['a' => 'foo', 'b' => 'bar'], $collection->toArray());
    }

    public function testJsonSerialize(): void
    {
        $this->assertSame('{"a":1,"b":2}', json_encode(new Collection(['a' => 1, 'b' => 2])));
        $this->assertSame('[1,2]', json_encode(new Collection([1, 2])));
    }

    public function testShortHandFunction(): void
    {
        $collection = c(['foo' => 'bar', 'baz' => 'qux']);

        $this->assertInstanceOf(Collection::class, $collection);
    }

    public function testPluckWithObjects(): void
    {
        $obj1 = new \stdClass();
        $obj1->id = 1;
        $obj1->name = 'foo';

        $obj2 = new \stdClass();
        $obj2->id = 2;
        $obj2->name = 'bar';

        $obj3 = new \stdClass();
        $obj3->id = 3;
        $obj3->name = 'baz';

        $collection = new Collection([$obj1, $obj2, $obj3]);

        $plucked = $collection->pluck('id');
        $this->assertSame([1, 2, 3], $plucked->toArray());

        $plucked = $collection->pluck('name');
        $this->assertSame(['foo', 'bar', 'baz'], $plucked->toArray());
    }

    public function testPluckWithArrays(): void
    {
        $collection = new Collection([
            ['id' => 1, 'name' => 'foo'],
            ['id' => 2, 'name' => 'bar'],
            ['id' => 3, 'name' => 'baz'],
        ]);

        $plucked = $collection->pluck('id');
        $this->assertSame([1, 2, 3], $plucked->toArray());

        $plucked = $collection->pluck('name');
        $this->assertSame(['foo', 'bar', 'baz'], $plucked->toArray());
    }

    public function testPluckThrowsExceptionOnInvalidData(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->expectException('LogicException');
        (void)$collection->pluck('id');
    }

    public function testPluckThrowsOnMissingArrayKey(): void
    {
        $collection = new Collection([['id' => 1], ['name' => 'foo']]);

        $this->expectException(\OutOfBoundsException::class);
        (void)$collection->pluck('id');
    }

    public function testPluckThrowsOnMissingProperty(): void
    {
        $collection = new Collection([new \stdClass()]);

        $this->expectException(\OutOfBoundsException::class);
        (void)$collection->pluck('id');
    }

    public function testPluckThrowsOnUninitializedProperty(): void
    {
        $collection = new Collection([new class {
            public int $id;
        }]);

        $this->expectException(\OutOfBoundsException::class);
        (void)$collection->pluck('id');
    }

    public function testPluckUninitializedPublicPropertyWithMagicGetter(): void
    {
        $collection = new Collection([new class {
            public int $id;

            public function __get(string $name): int
            {
                return 42;
            }
        }]);

        $this->expectException(\OutOfBoundsException::class);
        (void)$collection->pluck('id');
    }

    public function testPluckUnsetPublicPropertyWithMagicGetter(): void
    {
        $object = new class {
            public int $id;

            public function __get(string $name): int
            {
                return 42;
            }
        };
        unset($object->id);

        $this->assertSame([42], (new Collection([$object]))->pluck('id')->toArray());
    }

    public function testPluckPreservesErrorsInsideMagicGetter(): void
    {
        $object = new class {
            public int $id;
            private int $source; // @phpstan-ignore property.onlyRead

            public function __get(string $name): int
            {
                return $this->source;
            }
        };
        unset($object->id);

        $this->expectException(\Error::class);
        $this->expectExceptionMessage('::$source must not be accessed before initialization');
        (void)(new Collection([$object]))->pluck('id');
    }

    public function testPluckPrivatePropertyWithMagicGetter(): void
    {
        $collection = new Collection([new class {
            private int $id = 42;

            public function __get(string $name): int
            {
                return $this->id;
            }
        }]);

        $this->assertSame([42], $collection->pluck('id')->toArray());
    }

    public function testPluckVirtualPropertyReturningNull(): void
    {
        $collection = new Collection([new class {
            public ?int $id {
                get => null;
            }
        }]);

        $this->assertSame([null], $collection->pluck('id')->toArray());
    }

    public function testPluckThrowsOnInaccessibleProperty(): void
    {
        $collection = new Collection([new \RuntimeException('example')]);

        $this->expectException(\OutOfBoundsException::class);
        (void)$collection->pluck('message');
    }

    public function testPluckReturnsNullValues(): void
    {
        $obj = new \stdClass();
        $obj->id = null;

        $collection = new Collection([['id' => null], $obj, new Collection(['id' => null])]);

        $this->assertSame([null, null, null], $collection->pluck('id')->toArray());
    }

    public function testSlice(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $sliced = $collection->slice(0, 2);
        $this->assertSame(['foo', 'bar'], $sliced->toArray());

        $sliced = $collection->slice(1, 1);
        $this->assertSame(['bar'], $sliced->toArray());
    }

    public function testDiff(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);
        $collection2 = new Collection(['bar']);

        $diff = $collection->diff(['foo'], $collection2);

        $this->assertSame([2 => 'baz'], $diff->toArray());
    }

    public function testIntersect(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);
        $collection2 = new Collection(['bar', 'baz']);

        $intersection = $collection->intersect($collection2);

        $this->assertSame([1 => 'bar', 2 => 'baz'], $intersection->toArray());
    }

    public function testUnique(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz', 'foo', 'baz']);

        $unique = $collection->unique();

        $this->assertSame(['foo', 'bar', 'baz'], $unique->toArray());
    }

    public function testUniqueStrict(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $collection = new Collection([$obj1, $obj2, $obj1, $obj2]);

        $this->assertSame([$obj1, $obj2], $collection->unique(true)->toArray());
    }

    public function testImplode(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertSame('foo,bar,baz', $collection->implode());
        $this->assertSame('foo bar baz', $collection->implode(' '));
    }

    public function testImplodeThrowsOnNonStringableValue(): void
    {
        $this->expectException(\LogicException::class);

        (new Collection([new \stdClass()]))->implode();
    }

    public function testImplodeWithStringableAndNull(): void
    {
        $stringable = new class implements \Stringable {
            public function __toString(): string
            {
                return 'foo';
            }
        };

        $this->assertSame('foo,,1', (new Collection([$stringable, null, 1]))->implode());
    }

    public function testReverse(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertSame(['baz', 'bar', 'foo'], $collection->reverse()->toArray());

        $collection = new Collection([1 => 'foo', 2 => 'bar', 3 => 'baz']);
        $this->assertSame([3 => 'baz', 2 => 'bar', 1 => 'foo'], $collection->reverse(true)->toArray());
    }

    public function testFlip(): void
    {
        $collection = new Collection([1 => 'foo', 2 => 'bar', 3 => 'baz']);

        $this->assertSame(['foo' => 1, 'bar' => 2, 'baz' => 3], $collection->flip()->toArray());
    }

    public function testFlipThrowsOnNonKeyValue(): void
    {
        $this->expectException(\LogicException::class);

        (void)(new Collection([1.5]))->flip();
    }

    public function testFlatten(): void
    {
        $collection = new Collection([1, 2, [3, 4, [5, 6]]]);
        $this->assertSame([1, 2, 3, 4, 5, 6], $collection->flatten()->toArray());
    }

    public function testFlattenNestedCollections(): void
    {
        $collection = new Collection([1, new Collection([2, [3, new Collection(['a' => 4])]])]);

        $this->assertSame([1, 2, 3, 4], $collection->flatten()->toArray());
    }

    public function testGetThrowsOnMissingKey(): void
    {
        $this->expectException(\OutOfBoundsException::class);

        (new Collection(['foo' => 'bar']))->get('baz');
    }

    public function testArrayAccessGetThrowsOnMissingKey(): void
    {
        /** @var Collection<string, string> $collection */
        $collection = new Collection();

        $this->expectException(\OutOfBoundsException::class);

        $value = $collection['foo'];
    }

    public function testGetReturnsNullValue(): void
    {
        $this->assertNull((new Collection(['foo' => null, 'bar' => 'baz']))->get('foo'));
    }

    public function testArrayAccessWithNonKeyOffsets(): void
    {
        $collection = new Collection([1 => 'foo']);

        // These offsets are deliberately outside TKey to test how PHP's loose offsets are handled.
        $this->assertFalse(isset($collection[true])); // @phpstan-ignore isset.offset, method.alreadyNarrowedType
        $this->assertFalse(isset($collection[1.0])); // @phpstan-ignore isset.offset, method.alreadyNarrowedType

        unset($collection[true]); // @phpstan-ignore unset.offset

        $this->assertSame([1 => 'foo'], $collection->toArray());
    }

    public function testSliceWithoutLength(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertSame(['bar', 'baz'], $collection->slice(1)->toArray());
    }

    public function testDiffWithObjectsAndArrays(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $this->assertSame([1 => $obj2], (new Collection([$obj1, $obj2]))->diff([$obj1])->toArray());
        $this->assertSame([1 => [2]], (new Collection([[1], [2]]))->diff([[1]])->toArray());
    }

    public function testDiffIsStrict(): void
    {
        $this->assertSame([1 => 1], (new Collection(['1', 1]))->diff(['1'])->toArray());
    }

    public function testIntersectWithMultipleIterables(): void
    {
        $collection = new Collection(['foo', 'bar', 'baz']);

        $this->assertSame([1 => 'bar'], $collection->intersect(['bar', 'baz'], new Collection(['foo', 'bar']))->toArray());
    }

    public function testIntersectWithObjects(): void
    {
        $obj1 = new \stdClass();
        $obj2 = new \stdClass();

        $this->assertSame([1 => $obj2], (new Collection([$obj1, $obj2]))->intersect([$obj2])->toArray());
    }

    public function testUniqueWithObjects(): void
    {
        $obj1 = new \stdClass();
        $obj1->id = 1;
        $obj2 = new \stdClass();
        $obj2->id = 1;

        $this->assertSame([$obj1], (new Collection([$obj1, $obj2]))->unique()->toArray());
        $this->assertSame([$obj1, $obj2], (new Collection([$obj1, $obj2]))->unique(true)->toArray());
    }

    public function testDiscardingTransformResultWarns(): void
    {
        $messages = [];
        set_error_handler(static function (int $errno, string $message) use (&$messages): bool {
            $messages[] = $message;

            return true;
        });

        try {
            // A dynamic call hides the discarded result from PHPStan, but PHP still checks #[\NoDiscard].
            $method = 'filter';
            (new Collection([1, 2]))->$method();
        } finally {
            restore_error_handler();
        }

        $this->assertCount(1, $messages);
        $this->assertStringContainsString('filter()', $messages[0]);
    }

    public function testMethodsReturnSubclassInstances(): void
    {
        $collection = new SubCollection(['foo', 'bar']);

        $this->assertInstanceOf(SubCollection::class, $collection->filter());
        $this->assertInstanceOf(SubCollection::class, $collection->map(static fn ($v) => $v));
        $this->assertInstanceOf(SubCollection::class, SubCollection::create());
    }
}

/**
 * @template TKey of array-key
 * @template T
 *
 * @extends Collection<TKey, T>
 */
class SubCollection extends Collection
{
}
