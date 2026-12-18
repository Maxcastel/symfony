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

class RedirectFromWithRouteReplacedByAliasController
{
    #[Route('/', name: 'home')]
    #[RedirectFrom('/index.html')]
    public function home()
    {
    }

    #[Route('/welcome', alias: ['home'])]
    public function welcome()
    {
    }
}
