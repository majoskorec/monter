<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Image;
use App\Entity\Page;

final class AdminImageControllerTest extends ControllerTestCase
{
    public function testCreate(): void
    {
        $this->login();
        $id = $this->page->getId();
        $this->submit('/admin/image/create/' . $id . '/title', 'Vytvor', [
            'image[title]' => 'Logo',
            'image[file]' => self::PNG,
        ]);
        self::assertResponseRedirects('/admin/page/' . $id . '/edit');
        $image = $this->em->find(Page::class, $id)?->getTitleImg();
        self::assertNotNull($image);
        self::assertSame('Logo', $image->getTitle());
        self::assertSame(self::pngData(), $image->getImage());
    }

    public function testNonPngUploadIsRejected(): void
    {
        $this->login();
        $this->submit('/admin/image/create/' . $this->page->getId() . '/title', 'Vytvor', [
            'image[title]' => 'Invalid',
            'image[file]' => __DIR__ . '/../../assets/images/folder.gif',
        ]);
        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#image_file.is-invalid');
        self::assertSame(0, $this->em->getRepository(Image::class)->count([]));
    }

    public function testEdit(): void
    {
        $this->login();
        $id = $this->createImage();
        $path = '/admin/image/' . $id . '/edit/' . $this->page->getId();
        $this->submit($path, 'Uprav', ['image[title]' => 'Updated', 'image[file]' => self::PNG]);
        self::assertResponseRedirects($path);
        $image = $this->em->find(Image::class, $id);
        self::assertSame('Updated', $image?->getTitle());
        self::assertSame(self::pngData(), $image->getImage());
    }

    public function testDelete(): void
    {
        $this->login();
        $id = $this->createImage();
        $pageId = $this->page->getId();
        $this->client->request('GET', '/admin/image/' . $id . '/delete/' . $pageId);
        self::assertResponseRedirects('/admin/page/' . $pageId . '/edit');
        $this->em->clear();
        self::assertNull($this->em->find(Image::class, $id));
        $page = $this->em->find(Page::class, $pageId);
        self::assertNotNull($page);
        self::assertNull($page->getTitleImg());
    }

    private function createImage(): int
    {
        $image = new Image();
        $image->setTitle('Original');
        $image->setImage('data');
        $this->page->setTitleImg($image);
        $this->em->persist($image);
        $this->em->flush();

        return $image->getId();
    }
}
