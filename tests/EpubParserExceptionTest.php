<?php
/**
 * Created by PhpStorm.
 * User: liuyang
 * Date: 2019/4/8
 * Time: 下午4:52
 */
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use lywzx\epub\EpubParser;


class EpubParserExceptionTest extends TestCase
{
    public function testFileNotExistsException() {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Failed opening ebook:');
        $epub = new EpubParser(__DIR__ . '/a.epub');
    }

    public function testFileNotValidatedEpubFileException() {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage("Error: can't get stream to epub file");
        $epub = new EpubParser(__DIR__ . '/not_validated.epub');
    }

    public function testFileNotValidatedEpubFileMimeTypeException() {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('The epub file is not validated');
        $epub = new EpubParser(__DIR__ . '/not_validated_mimetype.epub');
    }
}
