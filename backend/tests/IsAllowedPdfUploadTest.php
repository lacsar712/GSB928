<?php
use PHPUnit\Framework\TestCase;

class IsAllowedPdfUploadTest extends TestCase
{
    public function testApplicationPdfReturnsTrue(): void
    {
        $this->assertTrue(is_allowed_pdf_upload('application/pdf'));
    }

    public function testImageJpegReturnsFalse(): void
    {
        $this->assertFalse(is_allowed_pdf_upload('image/jpeg'));
    }

    public function testImagePngReturnsFalse(): void
    {
        $this->assertFalse(is_allowed_pdf_upload('image/png'));
    }

    public function testTextPlainReturnsFalse(): void
    {
        $this->assertFalse(is_allowed_pdf_upload('text/plain'));
    }

    public function testApplicationOctetStreamReturnsFalse(): void
    {
        $this->assertFalse(is_allowed_pdf_upload('application/octet-stream'));
    }

    public function testEmptyStringReturnsFalse(): void
    {
        $this->assertFalse(is_allowed_pdf_upload(''));
    }
}
