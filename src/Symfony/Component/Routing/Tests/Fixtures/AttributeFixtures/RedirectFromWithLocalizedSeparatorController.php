<?php

/*
 * This file is part of the Symfony package.
 *
 * (c) Fabien Potencier <fabien@symfony.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Symfony\Component\Routing\Tests\Fixtures\AttributeFixtures;

use Symfony\Component\Routing\Attribute\RedirectFrom;
use Symfony\Component\Routing\Attribute\Route;

class RedirectFromWithLocalizedSeparatorController
{
    #[Route(['fr' => '/fr/blog/{slug}.html', 'en' => '/blog/{slug}'], name: 'post')]
    #[RedirectFrom('/articles/{slug}')]
    public function post()
    {
    }

    #[Route(['fr' => '/fr/news/{slug}.html', 'en' => '/news/{slug}.html'], name: 'news')]
    #[RedirectFrom('/old-news/{slug}')]
    public function news()
    {
    }
}
