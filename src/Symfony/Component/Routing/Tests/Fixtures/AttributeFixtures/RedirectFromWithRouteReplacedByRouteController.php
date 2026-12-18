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

class RedirectFromWithRouteReplacedByRouteController
{
    #[Route('/v2/items/{id}', name: 'item')]
    #[RedirectFrom('/old-items/{id}')]
    public function v2()
    {
    }

    #[Route('/v3/items/{uuid}', name: 'item')]
    public function v3()
    {
    }
}
