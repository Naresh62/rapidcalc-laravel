<?php
namespace Tests\Feature;
use App\Support\CalculatorGroveEditorial;
use Tests\TestCase;
class CalculatorGroveEditorialTest extends TestCase
{
    public function test_editorial_markdown_preserves_content_and_uses_unique_section_ids(): void
    {
        $data=CalculatorGroveEditorial::blog("Intro paragraph.\n\n## Worked example: 6 × 7\n\n**42**\n\n## FAQ\n\n### How?\n\nBy multiplication.\n\n## FAQ\n\nAnother answer.");
        $sections=$data['sections'];
        $this->assertCount(4,$sections);
        $this->assertSame('Worked example: 6 × 7',$sections[1]['heading']);
        $this->assertSame('example',$sections[1]['kind']);
        $this->assertStringContainsString('<strong>42</strong>',$sections[1]['html']);
        $this->assertSame('faq',$sections[2]['kind']);
        $this->assertNotSame($sections[2]['id'],$sections[3]['id']);
        $this->assertGreaterThanOrEqual(1,$data['minutes']);
    }
    public function test_editorial_markdown_strips_raw_html_and_unsafe_links(): void
    {
        $result=CalculatorGroveEditorial::blog("## Test\n\n<script>alert(1)</script>\n\n[x](javascript:alert(1))\n\n[Safe](/area-calculator)");
        $html=implode('',array_column($result['sections'],'html'));
        $this->assertStringNotContainsString('<script>',$html);
        $this->assertStringNotContainsString('href="javascript:',$html);
        $this->assertStringContainsString('href="/area-calculator"',$html);
    }
    public function test_editorial_kind_and_reading_time(): void
    {
        $this->assertSame('checklist',CalculatorGroveEditorial::kind('Checklist: verify input'));
        $this->assertSame('sources',CalculatorGroveEditorial::kind('Sources and further reading'));
        $this->assertSame('faq',CalculatorGroveEditorial::kind('Quick answers'));
        $this->assertSame(2,CalculatorGroveEditorial::minutes(str_repeat('word ',221)));
    }
}
