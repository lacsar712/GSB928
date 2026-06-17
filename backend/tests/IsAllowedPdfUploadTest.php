<?php
use PHPUnit\Framework\TestCase;

class IsAllowedPdfUploadTest extends TestCase
{
    public function testApplicationPdfReturnsTrue()
    {
        $this->assertTrue(is_allowed_pdf_upload('application/pdf'));
    }

    public function testTextHtmlReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload('text/html'));
    }

    public function testImagePngReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload('image/png'));
    }

    public function testApplicationJsonReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload('application/json'));
    }

    public function testEmptyStringReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload(''));
    }

    public function testNullReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload(null));
    }

    public function testApplicationPdfMixedCaseReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload('Application/PDF'));
    }
}
