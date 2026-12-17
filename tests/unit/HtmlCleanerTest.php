<?php

use App\Libraries\HtmlCleaner;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class HtmlCleanerTest extends CIUnitTestCase
{
    public function testRemovesDangerousMarkup(): void
    {
        $html = (new HtmlCleaner())->clean('<p onclick="x()" style="position:fixed;text-align:center">A<script>alert(1)</script></p><a href="javascript:alert(1)">B</a><iframe src="https://x.test"></iframe>');

        $this->assertStringContainsString('<p style="text-align:center">A</p>', $html);

        foreach (['script', 'onclick', 'javascript', 'position', 'iframe'] as $forbidden) {
            $this->assertStringNotContainsString($forbidden, $html);
        }
    }

    public function testKeepsEditorMarkup(): void
    {
        $html = (new HtmlCleaner())->clean('<figure class="image image_resized" style="width:50%"><img src="/assets/contents/blogs/2026/a.jpg" alt="Foto"><figcaption>Ket</figcaption></figure><figure class="media"><oembed url="https://youtu.be/dQw4w9WgXcQ"></oembed></figure>');

        $this->assertStringContainsString('class="image image_resized" style="width:50%"', $html);
        $this->assertStringContainsString('src="/assets/contents/blogs/2026/a.jpg"', $html);
        $this->assertStringContainsString('<oembed url="https://youtu.be/dQw4w9WgXcQ">', $html);
    }

    public function testExcerptIsPlainText(): void
    {
        $this->assertSame('Zakat & infak dan…', (new HtmlCleaner())->excerpt('<h2>Zakat &amp; infak</h2><p>dan sedekah</p>', 18));
    }
}
