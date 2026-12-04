<?php

namespace App\Controller\Web;

use App\Security\WebMember;
use App\Web\Audiences;
use App\Web\PublicUrls;
use App\Web\SiteCookies;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

/**
 * The website's own pages, in its frame (top bar and footer): About, Referral, Developers and
 * contributors, and a page for each audience in "Who it's for". Public and indexable, except
 * Referral for a signed-in member, which shows their own link. Also the cookie notice's
 * Accept without JavaScript, and /join, where a referral link leads.
 */
final class SiteController extends WebController
{
    /** The public repositories (public/repos.txt), in the order the Developers page lists them. */
    public const REPOSITORIES = [
        ['name' => 'architecture-public', 'text' => 'The architecture: how the platform is designed, and the decisions behind it.'],
        ['name' => 'docs-public', 'text' => 'Documentation and the roadmap: what is built and what is still to do.'],
        ['name' => 'contracts-public', 'text' => 'The API contracts every client and server is built against.'],
        ['name' => 'api-symfony-public', 'text' => 'The structure of the first backend, in PHP and Symfony.'],
        ['name' => 'flutter-public', 'text' => 'The structure of the Android and iOS app, in Flutter.'],
        ['name' => 'ui-public', 'text' => 'Screens from the design reference.'],
        ['name' => 'react-public', 'text' => 'A web client in React.'],
        ['name' => 'api-spring-public', 'text' => 'A backend in Java and Spring.'],
        ['name' => 'api-dotnet-public', 'text' => 'A backend in C# and .NET.'],
        ['name' => 'api-python-public', 'text' => 'A backend in Python.'],
        ['name' => 'video-gen-public', 'text' => 'Video generation for creators.'],
        ['name' => 'control-plane-public', 'text' => 'The control plane.'],
        ['name' => 'data-plane-public', 'text' => 'The data plane.'],
    ];

    /** The cookie notice's Accept: a stateless token (config/packages/framework.yaml). */
    public const COOKIES_CSRF_TOKEN_ID = 'web_cookies';

    public const ORGANISATION_URL = 'https://github.com/Faka-iAction';

    public function __construct(
        private readonly PublicUrls $urls,
        private readonly CsrfTokenManagerInterface $csrf,
    ) {
        throw new \LogicException('Not published: the implementation is private.');
    }

    #[Route('/about', name: 'web_about', methods: [Request::METHOD_GET])]
    public function about(): Response
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    #[Route('/developers', name: 'web_developers', methods: [Request::METHOD_GET])]
    public function developers(): Response
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    /** Referral (ui-spec 9.3): how inviting works, and the member's own link when signed in. */
    #[Route('/referral', name: 'web_referral', methods: [Request::METHOD_GET])]
    public function referral(): Response
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    /**
     * Where a referral link leads. Referral rewards are not decided, so the code is not kept:
     * the visitor is sent to sign in, and from there to Discover.
     */
    #[Route('/join', name: 'web_join', methods: [Request::METHOD_GET])]
    public function join(): Response
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    #[Route('/for/{slug}', name: 'web_audience', requirements: ['slug' => Audiences::SLUGS], methods: [Request::METHOD_GET])]
    public function audience(string $slug): Response
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    /**
     * The cookie notice's Accept, for a browser without JavaScript (web.js sets the same
     * cookie itself). Back to the page the visitor was on, on this site only.
     */
    #[Route('/cookies/accept', name: 'web_cookies_accept', methods: [Request::METHOD_POST])]
    public function acceptCookies(Request $request): Response
    {
        throw new \LogicException('Not published: the implementation is private.');
    }
}
