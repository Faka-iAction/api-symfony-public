<?php

namespace App\Web;

/**
 * Who FAKA iAction is for (the website's "Who it's for", service verticals plan v0.1, waves 1
 * and 2, MVP2): a box on the landing page and a page of its own at /for/{slug}, with the flow
 * from the room to a lasting connection. "Now" is only what is built: requests, votes and
 * shout-outs. Paid actions wait for payments to go live; everything marked Next or Later is
 * not available yet, and each page says so.
 *
 * @phpstan-type Audience array{
 *     slug: string, name: string, stage: string, summary: string, lead: string,
 *     flow: list<array{icon: string, title: string, text: string}>,
 *     uses: list<array{title: string, text: string}>,
 *     now: string, later: string,
 * }
 */
final class Audiences
{
    public const STAGE_FIRST = 'First';
    public const STAGE_NEXT = 'Next';
    public const STAGE_LATER = 'Later';

    /** @return list<Audience> */
    public static function all(): array
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    /** @return Audience|null */
    public static function find(string $slug): ?array
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    /** The route requirement: every slug, and nothing else. */
    public const SLUGS = 'djs|musicians|radio|streamers|educators|services|communities|creator-businesses';
}
