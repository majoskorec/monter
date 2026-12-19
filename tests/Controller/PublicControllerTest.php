<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;

final class PublicControllerTest extends ControllerTestCase
{
    /** @return iterable<int, array{string}> */
    public static function missingUrls(): iterable
    {
        yield ['/missing'];
        yield ['/missing/gallery'];
        yield ['/index/gallery'];
        yield ['/index/gallery/missing'];
    }

    public function testIndexRedirectsToPage(): void
    {
        $this->client->request('GET', '/');
        self::assertResponseRedirects('/index');
        $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('title', 'Úvod');
    }

    public function testGalleryNavigation(): void
    {
        $this->gallery('first');
        $this->gallery('second');
        $this->em->clear();
        $this->client->request('GET', '/index/gallery');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('img[alt="First"]');
        $this->client->click($this->client->getCrawler()->filter('a.next')->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('img[alt="Second"]');
        self::assertSelectorExists('a[href$="/index/gallery/first"]');
    }

    #[DataProvider('missingUrls')]
    public function testMissingContent(string $url): void
    {
        $this->client->request('GET', $url);
        self::assertResponseStatusCodeSame(404);
    }
}
