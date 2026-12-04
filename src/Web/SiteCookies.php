<?php

namespace App\Web;

/**
 * Every cookie the public web sets, in one place: the cookie policy (/legal/cookies) lists
 * these and nothing else. None of them tracks a visitor or is shared with anyone. The session
 * and guest cookies are set by the server (the guest one in GuestCookie); the choices are
 * written by web.js, or by the server for Accept without JavaScript, and read by the server
 * only to avoid showing something twice.
 */
final class SiteCookies
{
    /** The session of a signed-in member (config/packages/framework.yaml). */
    public const SESSION = 'faka_session';
    /** The visitor accepted the cookie notice. */
    public const ACCEPTED = 'faka_cookies';
    /** The visitor has seen the web app's onboarding, so it is not shown again. */
    public const ONBOARDED = 'faka_onboarded';
    /** The visitor closed the offer to install the web app. */
    public const INSTALL_DISMISSED = 'faka_install';
    /** Light or dark, when the visitor picked one. */
    public const THEME = 'faka_theme';

    /** How long the remembered choices last: one year. */
    public const CHOICE_LIFETIME = 31536000;

    /**
     * What the cookie policy says about each cookie.
     *
     * @return list<array{name: string, purpose: string, lasts: string, kind: string}>
     */
    public static function all(): array
    {
        throw new \LogicException('Not published: the implementation is private.');
    }
}
