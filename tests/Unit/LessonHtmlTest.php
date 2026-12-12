<?php
namespace Tests\Unit;

use App\Support\LessonHtml;
use PHPUnit\Framework\TestCase;

class LessonHtmlTest extends TestCase
{
    public function test_safe_formatting_and_japanese_are_preserved(): void
    {
        $html = LessonHtml::clean('<h2>日本語</h2><p><b>私</b>は学生です。</p><table><tr><td>意味</td></tr></table>');
        $this->assertStringContainsString('<h2>日本語</h2>', $html);
        $this->assertStringContainsString('<b>私</b>', $html);
        $this->assertStringContainsString('<td>意味</td>', $html);
        $this->assertStringContainsString('日本語', LessonHtml::plain($html));
    }
    public function test_scripts_attributes_and_unsafe_urls_are_removed(): void
    {
        $html = LessonHtml::clean('<p onclick="alert(1)">Hello<script>alert(1)</script><img src=x onerror=alert(1)><a href="javascript:alert(1)">bad</a><svg onload="alert(1)"></svg><a href="https://example.com">good</a></p>');
        foreach (['onclick','<script','<img','onerror','javascript:','<svg','onload'] as $bad) $this->assertStringNotContainsString($bad,$html);
        $this->assertStringContainsString('href="https://example.com"',$html);
    }
    public function test_only_https_without_credentials_is_allowed(): void
    {
        $this->assertNull(LessonHtml::safeUrl('javascript:alert(1)'));
        $this->assertNull(LessonHtml::safeUrl('https://user:pass@example.com'));
        $this->assertNull(LessonHtml::safeUrl('http://example.com'));
        $this->assertSame('https://example.com/video',LessonHtml::safeUrl('https://example.com/video'));
    }
}
