<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Entity\Image;
use App\Entity\Page;
use App\Model\PageImage;
use PHPUnit\Framework\TestCase;

final class PageImageTest extends TestCase
{
    public function testEmptyImage(): void
    {
        $item = new PageImage(Page::IMG_TITLE, null);
        self::assertFalse($item->isSet());
        self::assertNull($item->id());
        self::assertNull($item->data());
        self::assertNull($item->title());
    }

    public function testImageDataAndTitle(): void
    {
        $image = new Image();
        $image->setTitle('Logo');
        $image->setImage('YWJj');
        $item = new PageImage(Page::IMG_TITLE, $image);
        self::assertTrue($item->isSet());
        self::assertSame('Logo', $item->title());
        self::assertSame('YWJj', $item->data());
    }
}
