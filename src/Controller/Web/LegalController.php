<?php

namespace App\Controller\Web;

use App\Security\WebMember;
use App\Web\PublicUrls;
use App\Web\SiteCookies;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * The legal documents (ui-spec 8.12): terms and conditions, disclaimer, privacy policy and cookie policy, in
 * the website's frame. Public and indexable. Each is a draft until it has been reviewed and
 * comes into force, and says so at the top.
 */
final class LegalController extends WebController
{
    public const DOCUMENTS = ['terms' => 'Terms and conditions', 'disclaimer' => 'Disclaimer', 'privacy' => 'Privacy policy', 'cookies' => 'Cookie policy'];

    public function __construct(private readonly PublicUrls $urls)
    {
        throw new \LogicException('Not published: the implementation is private.');
    }

    #[Route('/legal/{id}', name: 'web_legal', requirements: ['id' => 'terms|disclaimer|privacy|cookies'], methods: ['GET'])]
    public function __invoke(string $id): Response
    {
        throw new \LogicException('Not published: the implementation is private.');
    }
}
