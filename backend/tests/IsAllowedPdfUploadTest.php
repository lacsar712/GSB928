<?php
use PHPUnit\Framework\TestCase;

function load_is_allowed_pdf_upload()
{
    $content = file_get_contents(__DIR__ . '/../src/func.php');
    $pattern = '/function is_allowed_pdf_upload\(.*?\n\}/s';
    if (preg_match($pattern, $content, $matches)) {
        eval($matches[0]);
    }
}

load_is_allowed_pdf_upload();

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

    public function testImageJpegReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload('image/jpeg'));
    }

    public function testApplicationJsonReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload('application/json'));
    }

    public function testEmptyStringReturnsFalse()
    {
        $this->assertFalse(is_allowed_pdf_upload(''));
    }
}
