<?php

namespace Wexample\SymfonyEditorial\Helper;

use Wexample\SymfonyEditorial\Interface\PositionedInterface;

/**
 * Items of a list kept in line: numbered from 1 without a gap, each once.
 */
final class PositionHelper
{
    /**
     * @template T of PositionedInterface
     *
     * @param iterable<T> $items
     *
     * @return list<T> by their position, whatever order they are held in
     */
    public static function inOrder(iterable $items): array
    {
        $ordered = is_array($items) ? array_values($items) : iterator_to_array($items, false);
        usort($ordered, static fn (PositionedInterface $a, PositionedInterface $b): int => $a->getPosition() <=> $b->getPosition());

        return $ordered;
    }

    /**
     * `$item` put at `$position` among `$items` — at the end without one, or
     * past the end —, moved there if it already stands among them, and every
     * one numbered again.
     *
     * @template T of PositionedInterface
     *
     * @param iterable<T> $items
     * @param T $item
     * @param int|null $position from 1
     */
    public static function place(
        iterable $items,
        PositionedInterface $item,
        ?int $position = null
    ): void {
        $others = array_values(array_filter(
            self::inOrder($items),
            static fn (PositionedInterface $other): bool => $other !== $item
        ));
        $index = null === $position ? count($others) : max(0, min($position - 1, count($others)));
        array_splice($others, $index, 0, [$item]);

        self::number($others);
    }

    /**
     * Numbered again from 1 in the order they stand, the gap one leaving
     * closed.
     *
     * @param iterable<PositionedInterface> $items
     */
    public static function renumber(iterable $items): void
    {
        self::number(self::inOrder($items));
    }

    /**
     * @param list<PositionedInterface> $items in the order they are to be numbered
     */
    private static function number(array $items): void
    {
        foreach ($items as $index => $item) {
            $item->setPosition($index + 1);
        }
    }
}
