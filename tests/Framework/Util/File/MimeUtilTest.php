<?php

namespace EasyApiCore\Tests\Framework\Util\File;

use EasyApiCore\Util\File\MimeUtil;
use PHPUnit\Framework\TestCase;

class MimeUtilTest extends TestCase
{
    public function testMimesImageContainsExpectedTypes(): void
    {
        $this->assertContains(MimeUtil::MIME_IMAGE_JPEG, MimeUtil::MIMES_IMAGE);
        $this->assertContains(MimeUtil::MIME_IMAGE_PNG, MimeUtil::MIMES_IMAGE);
        $this->assertContains(MimeUtil::MIME_IMAGE_GIF, MimeUtil::MIMES_IMAGE);
        $this->assertContains(MimeUtil::MIME_IMAGE_BMP, MimeUtil::MIMES_IMAGE);
        $this->assertContains(MimeUtil::MIME_IMAGE_SVG_XML, MimeUtil::MIMES_IMAGE);
    }

    public function testMimesImageWebContainsExpectedTypes(): void
    {
        $this->assertContains(MimeUtil::MIME_IMAGE_JPEG, MimeUtil::MIMES_IMAGE_WEB);
        $this->assertContains(MimeUtil::MIME_IMAGE_PNG, MimeUtil::MIMES_IMAGE_WEB);
        $this->assertContains(MimeUtil::MIME_IMAGE_GIF, MimeUtil::MIMES_IMAGE_WEB);
        $this->assertContains(MimeUtil::MIME_IMAGE_SVG_XML, MimeUtil::MIMES_IMAGE_WEB);
    }

    public function testMimesImageWebMinimalContainsExpectedTypes(): void
    {
        $this->assertContains(MimeUtil::MIME_IMAGE_JPEG, MimeUtil::MIMES_IMAGE_WEB_MINIMAL);
        $this->assertContains(MimeUtil::MIME_IMAGE_PNG, MimeUtil::MIMES_IMAGE_WEB_MINIMAL);
        $this->assertContains(MimeUtil::MIME_IMAGE_X_PNG, MimeUtil::MIMES_IMAGE_WEB_MINIMAL);
        $this->assertContains(MimeUtil::MIME_IMAGE_SVG_XML, MimeUtil::MIMES_IMAGE_WEB_MINIMAL);
        $this->assertCount(4, MimeUtil::MIMES_IMAGE_WEB_MINIMAL);
    }

    public function testMimesAudioContainsExpectedTypes(): void
    {
        $this->assertContains(MimeUtil::MIME_AUDIO_MP3, MimeUtil::MIMES_AUDIO);
        $this->assertContains(MimeUtil::MIME_AUDIO_WAV, MimeUtil::MIMES_AUDIO);
        $this->assertContains(MimeUtil::MIME_AUDIO_OGG, MimeUtil::MIMES_AUDIO);
        $this->assertContains(MimeUtil::MIME_AUDIO_MPEG, MimeUtil::MIMES_AUDIO);
    }

    public function testMimesTextDocumentContainsExpectedTypes(): void
    {
        $this->assertContains(MimeUtil::MIME_TEXT_PLAIN, MimeUtil::MIMES_TEXT_DOCUMENT);
        $this->assertContains(MimeUtil::MIME_APPLICATION_PDF, MimeUtil::MIMES_TEXT_DOCUMENT);
        $this->assertContains(MimeUtil::MIME_TEXT_RTF, MimeUtil::MIMES_TEXT_DOCUMENT);
    }

    public function testMimesVideoContainsExpectedTypes(): void
    {
        $this->assertContains(MimeUtil::MIME_VIDEO_MP4, MimeUtil::MIMES_VIDEO);
        $this->assertContains(MimeUtil::MIME_VIDEO_AVI, MimeUtil::MIMES_VIDEO);
        $this->assertContains(MimeUtil::MIME_VIDEO_MPEG, MimeUtil::MIMES_VIDEO);
        $this->assertContains(MimeUtil::MIME_VIDEO_WEBM, MimeUtil::MIMES_VIDEO);
    }

    public function testMimesCompressedContainsExpectedTypes(): void
    {
        $this->assertContains(MimeUtil::MIME_APPLICATION_ZIP, MimeUtil::MIMES_COMPRESSED);
        $this->assertContains(MimeUtil::MIME_APPLICATION_RAR, MimeUtil::MIMES_COMPRESSED);
        $this->assertContains(MimeUtil::MIME_APPLICATION_X_GZIP, MimeUtil::MIMES_COMPRESSED);
    }

    public function testImageMimeConstants(): void
    {
        $this->assertEquals('image/jpeg', MimeUtil::MIME_IMAGE_JPEG);
        $this->assertEquals('image/png', MimeUtil::MIME_IMAGE_PNG);
        $this->assertEquals('image/gif', MimeUtil::MIME_IMAGE_GIF);
        $this->assertEquals('image/bmp', MimeUtil::MIME_IMAGE_BMP);
        $this->assertEquals('image/svg+xml', MimeUtil::MIME_IMAGE_SVG_XML);
    }

    public function testAudioMimeConstants(): void
    {
        $this->assertEquals('audio/mpeg', MimeUtil::MIME_AUDIO_MPEG);
        $this->assertEquals('audio/mp3', MimeUtil::MIME_AUDIO_MP3);
        $this->assertEquals('audio/wav', MimeUtil::MIME_AUDIO_WAV);
        $this->assertEquals('audio/ogg', MimeUtil::MIME_AUDIO_OGG);
    }

    public function testVideoMimeConstants(): void
    {
        $this->assertEquals('video/mp4', MimeUtil::MIME_VIDEO_MP4);
        $this->assertEquals('video/avi', MimeUtil::MIME_VIDEO_AVI);
        $this->assertEquals('video/mpeg', MimeUtil::MIME_VIDEO_MPEG);
        $this->assertEquals('video/webm', MimeUtil::MIME_VIDEO_WEBM);
    }

    public function testApplicationMimeConstants(): void
    {
        $this->assertEquals('application/pdf', MimeUtil::MIME_APPLICATION_PDF);
        $this->assertEquals('application/zip', MimeUtil::MIME_APPLICATION_ZIP);
        $this->assertEquals('application/x-gzip', MimeUtil::MIME_APPLICATION_X_GZIP);
    }

    public function testTextMimeConstants(): void
    {
        $this->assertEquals('text/plain', MimeUtil::MIME_TEXT_PLAIN);
        $this->assertEquals('text/rtf', MimeUtil::MIME_TEXT_RTF);
    }

    public function testMimesImageIsNotEmpty(): void
    {
        $this->assertNotEmpty(MimeUtil::MIMES_IMAGE);
        $this->assertIsArray(MimeUtil::MIMES_IMAGE);
    }

    public function testMimesImageWebIsSubsetOfMimesImage(): void
    {
        foreach (MimeUtil::MIMES_IMAGE_WEB as $mime) {
            $this->assertContains($mime, MimeUtil::MIMES_IMAGE);
        }
    }

    public function testMimesImageWebMinimalIsSubsetOfMimesImageWeb(): void
    {
        foreach (MimeUtil::MIMES_IMAGE_WEB_MINIMAL as $mime) {
            $this->assertContains($mime, MimeUtil::MIMES_IMAGE_WEB);
        }
    }

    public function testAllMimeArraysAreNotEmpty(): void
    {
        $this->assertNotEmpty(MimeUtil::MIMES_IMAGE);
        $this->assertNotEmpty(MimeUtil::MIMES_IMAGE_WEB);
        $this->assertNotEmpty(MimeUtil::MIMES_IMAGE_WEB_MINIMAL);
        $this->assertNotEmpty(MimeUtil::MIMES_AUDIO);
        $this->assertNotEmpty(MimeUtil::MIMES_TEXT_DOCUMENT);
        $this->assertNotEmpty(MimeUtil::MIMES_VIDEO);
        $this->assertNotEmpty(MimeUtil::MIMES_COMPRESSED);
    }

    public function testAllMimeArraysContainStrings(): void
    {
        foreach (MimeUtil::MIMES_IMAGE as $mime) {
            $this->assertIsString($mime);
            $this->assertStringContainsString('/', $mime);
        }

        foreach (MimeUtil::MIMES_AUDIO as $mime) {
            $this->assertIsString($mime);
            $this->assertStringContainsString('/', $mime);
        }

        foreach (MimeUtil::MIMES_VIDEO as $mime) {
            $this->assertIsString($mime);
            $this->assertStringContainsString('/', $mime);
        }
    }

    public function testMimeToExtensionsWithSingleExtension(): void
    {
        $this->assertEquals(['png'], MimeUtil::mimeToExtensions('image/png'));
        $this->assertEquals(['gif'], MimeUtil::mimeToExtensions('image/gif'));
        $this->assertEquals(['pdf'], MimeUtil::mimeToExtensions('application/pdf'));
        $this->assertEquals(['txt'], MimeUtil::mimeToExtensions('text/plain'));
        $this->assertEquals(['mp4'], MimeUtil::mimeToExtensions('video/mp4'));
        $this->assertEquals(['mp3'], MimeUtil::mimeToExtensions('audio/mpeg'));
    }

    public function testMimeToExtensionsWithMultipleExtensions(): void
    {
        $this->assertEquals(['jpeg', 'jpg'], MimeUtil::mimeToExtensions('image/jpeg'));
    }

    public function testMimeToExtensionsWithUnknownMime(): void
    {
        $this->assertNull(MimeUtil::mimeToExtensions('unknown/mime-type'));
        $this->assertNull(MimeUtil::mimeToExtensions('invalid'));
    }

    public function testMimeToExtensionsWithCommonMimes(): void
    {
        // Images
        $this->assertEquals(['svg'], MimeUtil::mimeToExtensions('image/svg+xml'));
        $this->assertEquals(['bmp'], MimeUtil::mimeToExtensions('image/bmp'));
        $this->assertEquals(['ico'], MimeUtil::mimeToExtensions('image/x-icon'));

        // Documents
        $this->assertEquals(['doc'], MimeUtil::mimeToExtensions('application/msword'));
        $this->assertEquals(['docx'], MimeUtil::mimeToExtensions('application/vnd.openxmlformats-officedocument.wordprocessingml.document'));
        // Note: 'application/vnd.ms-excel' maps to 'xlsx' in the current implementation
        $this->assertEquals(['xlsx'], MimeUtil::mimeToExtensions('application/vnd.ms-excel'));
        $this->assertEquals(['xlsx'], MimeUtil::mimeToExtensions('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'));
        $this->assertEquals(['ppt'], MimeUtil::mimeToExtensions('application/vnd.ms-powerpoint'));

        // Archives
        $this->assertEquals(['zip'], MimeUtil::mimeToExtensions('application/zip'));
        $this->assertEquals(['rar'], MimeUtil::mimeToExtensions('application/x-rar'));
        $this->assertEquals(['gzip'], MimeUtil::mimeToExtensions('application/x-gzip'));
        $this->assertEquals(['tar'], MimeUtil::mimeToExtensions('application/x-tar'));

        // Audio
        $this->assertEquals(['wav'], MimeUtil::mimeToExtensions('audio/wav'));
        $this->assertEquals(['ogg'], MimeUtil::mimeToExtensions('audio/ogg'));
        $this->assertEquals(['flac'], MimeUtil::mimeToExtensions('audio/x-flac'));

        // Video
        $this->assertEquals(['avi'], MimeUtil::mimeToExtensions('video/avi'));
        $this->assertEquals(['webm'], MimeUtil::mimeToExtensions('video/webm'));
        $this->assertEquals(['mov'], MimeUtil::mimeToExtensions('video/quicktime'));

        // Text/Code
        $this->assertEquals(['html'], MimeUtil::mimeToExtensions('text/html'));
        $this->assertEquals(['css'], MimeUtil::mimeToExtensions('text/css'));
        $this->assertEquals(['js'], MimeUtil::mimeToExtensions('application/x-javascript'));
        $this->assertEquals(['json'], MimeUtil::mimeToExtensions('application/json'));
        $this->assertEquals(['xml'], MimeUtil::mimeToExtensions('application/xml'));
        // Note: 'text/csv' is not in the mime map, returns null
        $this->assertNull(MimeUtil::mimeToExtensions('text/csv'));
        $this->assertEquals(['csv'], MimeUtil::mimeToExtensions('text/x-comma-separated-values'));
    }

    public function testGetMimesExtentionsWithSingleMime(): void
    {
        $extensions = MimeUtil::getMimesExtentions(['image/png']);
        $this->assertEquals(['png'], $extensions);
    }

    public function testGetMimesExtentionsWithMultipleMimes(): void
    {
        $extensions = MimeUtil::getMimesExtentions(['image/png', 'image/jpeg', 'image/gif']);
        $this->assertContains('png', $extensions);
        $this->assertContains('jpeg', $extensions);
        $this->assertContains('jpg', $extensions);
        $this->assertContains('gif', $extensions);
    }

    public function testGetMimesExtentionsRemovesDuplicates(): void
    {
        // image/jpeg returns ['jpeg', 'jpg'] and image/pjpeg returns ['jpeg']
        $extensions = MimeUtil::getMimesExtentions(['image/jpeg', 'image/pjpeg']);
        $this->assertContains('jpeg', $extensions);
        $this->assertContains('jpg', $extensions);
        // Should only have 'jpeg' once
        $this->assertEquals(2, count($extensions));
    }

    public function testGetMimesExtentionsWithUnknownMime(): void
    {
        $extensions = MimeUtil::getMimesExtentions(['unknown/mime']);
        $this->assertEmpty($extensions);
    }

    public function testGetMimesExtentionsWithEmptyArray(): void
    {
        $extensions = MimeUtil::getMimesExtentions([]);
        $this->assertEmpty($extensions);
    }

    public function testGetMimesExtentionsWithImageMimes(): void
    {
        $extensions = MimeUtil::getMimesExtentions(MimeUtil::MIMES_IMAGE_WEB_MINIMAL);
        $this->assertContains('jpeg', $extensions);
        $this->assertContains('jpg', $extensions);
        $this->assertContains('png', $extensions);
        $this->assertContains('svg', $extensions);
    }

    public function testGetMimesExtentionsWithAudioMimes(): void
    {
        $extensions = MimeUtil::getMimesExtentions(['audio/mpeg', 'audio/wav', 'audio/ogg']);
        $this->assertContains('mp3', $extensions);
        $this->assertContains('wav', $extensions);
        $this->assertContains('ogg', $extensions);
    }

    public function testGetMimesExtentionsWithVideoMimes(): void
    {
        $extensions = MimeUtil::getMimesExtentions(['video/mp4', 'video/avi', 'video/webm']);
        $this->assertContains('mp4', $extensions);
        $this->assertContains('avi', $extensions);
        $this->assertContains('webm', $extensions);
    }
}
