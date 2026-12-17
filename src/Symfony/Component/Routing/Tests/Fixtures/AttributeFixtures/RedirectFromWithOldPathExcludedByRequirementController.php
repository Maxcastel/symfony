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

class RedirectFromWithOldPathExcludedByRequirementController
{
    #[Route('/blog/{slug<[^/.]+>}', name: 'blog_show')]
    #[RedirectFrom('/blog/{slug}.html', permanent: true)]
    public function show()
    {
    }
}
