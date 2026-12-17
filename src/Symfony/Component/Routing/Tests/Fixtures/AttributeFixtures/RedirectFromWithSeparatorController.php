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

class RedirectFromWithSeparatorController
{
    #[Route('/blog/{slug}.html', name: 'post')]
    #[RedirectFrom('/articles/{slug}')]
    #[RedirectFrom('/posts/{slug<[a-z]+>}')]
    public function post()
    {
    }

    #[Route('/archive/{year}-{month}', name: 'archive')]
    #[RedirectFrom('/old-archive/{year}/{month}')]
    public function archive()
    {
    }

    #[Route('/news/{slug}', name: 'news')]
    #[RedirectFrom('/old-news/{slug}.html')]
    #[RedirectFrom('/latest-news', keepQueryParams: true)]
    public function news()
    {
    }

    #[Route('/files/{name}/{ext}', name: 'file')]
    #[RedirectFrom('/old-files/{name}.{ext}')]
    public function file()
    {
    }
}
