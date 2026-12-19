<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Image;
use App\Entity\Page;
use PHPUnit\Framework\TestCase;

final class PageTest extends TestCase
{
    public function testChildrenAreFilteredByRowWithDefaultOfOne(): void
    {
        $parent = new Page();
        $first = new Page();
        $second = new Page();
        $second->setRow(2);
        $parent->getChildPages()->add($first);
        $parent->getChildPages()->add($second);

        self::assertSame([$first], $parent->getChildPagesForRow(1)->getValues());
        self::assertSame([$second], $parent->getChildPagesForRow(2)->getValues());
        self::assertTrue($parent->getChildPagesForRow(3)->isEmpty());

        $second->setRow(null);
        self::assertSame([$first, $second], $parent->getChildPagesForRow(1)->getValues());
    }

    public function testImageTypesMapToSeparateFields(): void
    {
        $page = new Page();
        $images = [
            Page::IMG_BACK => new Image(),
            Page::IMG_BACK_HOVER => new Image(),
            Page::IMG_BUTTON => new Image(),
            Page::IMG_BUTTON_HOVER => new Image(),
            Page::IMG_CONTENT => new Image(),
            Page::IMG_DESCRIPTION => new Image(),
            Page::IMG_TITLE => new Image(),
        ];
        foreach ($images as $type => $image) {
            $page->setImage($image, $type);
        }
        $page->setImage(new Image(), 'unknown');

        self::assertSame($images[Page::IMG_BACK], $page->getBackImg());
        self::assertSame($images[Page::IMG_BACK_HOVER], $page->getBackImgHover());
        self::assertSame($images[Page::IMG_BUTTON], $page->getButtonImg());
        self::assertSame($images[Page::IMG_BUTTON_HOVER], $page->getButtonImgHover());
        self::assertSame($images[Page::IMG_CONTENT], $page->getContent());
        self::assertSame($images[Page::IMG_DESCRIPTION], $page->getDescriptionImg());
        self::assertSame($images[Page::IMG_TITLE], $page->getTitleImg());
        self::assertSame($images, array_column($page->getPageImages(), 'image', 'typ'));

        $page->setBackImg(null);
        $page->setBackImgHover(null);
        $page->setButtonImg(null);
        $page->setButtonImgHover(null);
        $page->setContent(null);
        $page->setDescriptionImg(null);
        $page->setTitleImg(null);
        foreach ($page->getPageImages() as $item) {
            self::assertFalse($item->isSet(), $item->typ);
        }
    }
}
