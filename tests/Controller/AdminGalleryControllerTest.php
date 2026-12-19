<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Gallery;

final class AdminGalleryControllerTest extends ControllerTestCase
{
    public function testCreateAndList(): void
    {
        $this->login();
        $id = $this->page->getId();
        $this->submit('/admin/gallery/create/' . $id, 'Vytvor', [
            'gallery[title]' => 'Album',
            'gallery[urlKey]' => 'album',
            'gallery[page]' => (string) $id,
            'gallery[file]' => self::PNG,
        ]);
        self::assertResponseRedirects('/admin/gallery/' . $id);
        $gallery = $this->em->getRepository(Gallery::class)->findOneBy(['urlKey' => 'album']);
        self::assertNotNull($gallery);
        self::assertSame($id, $gallery->getPage()->getId());
        self::assertSame(self::pngData(), $gallery->getImage()?->getImage());
        $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.card-header', 'Album');
    }

    public function testDuplicateKeyOnSamePageIsRejected(): void
    {
        $this->login();
        $this->gallery('album');
        $id = $this->page->getId();
        $this->submit('/admin/gallery/create/' . $id, 'Vytvor', [
            'gallery[title]' => 'Duplicate',
            'gallery[urlKey]' => 'album',
            'gallery[page]' => (string) $id,
            'gallery[file]' => self::PNG,
        ]);
        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#gallery_urlKey.is-invalid');
        self::assertSame(1, $this->em->getRepository(Gallery::class)->count([]));
    }

    public function testEdit(): void
    {
        $this->login();
        $id = $this->gallery('album')->getId();
        $path = '/admin/gallery/' . $id . '/edit';
        $this->submit($path, 'Uprav', ['gallery[title]' => 'Updated', 'gallery[file]' => self::PNG]);
        self::assertResponseRedirects($path);
        self::assertSame('Updated', $this->em->find(Gallery::class, $id)?->getTitle());
    }

    public function testDelete(): void
    {
        $this->login();
        $id = $this->gallery('album')->getId();
        $this->client->request('GET', '/admin/gallery/' . $id . '/delete');
        self::assertResponseRedirects('/admin/gallery/' . $this->page->getId());
        $this->em->clear();
        self::assertNull($this->em->find(Gallery::class, $id));
    }
}
