<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
use App\Support\RapidCalcHtml178;
final class RapidCalcHtml178Test extends TestCase
{
    public function test_removes_only_rapidcalc_markers_and_head_padding(): void
    {
        $html="<head>\n  <!-- RapidCalc Age V7 -->\n<link  rel=\"stylesheet\"   href=\"/a.css\">\n<!-- /RapidCalc Age V7 -->\n</head><body>\n  Hello  world\n</body>";
        $actual=RapidCalcHtml178::minify($html);
        $this->assertSame("<head><link rel=\"stylesheet\" href=\"/a.css\"></head><body>\n  Hello  world\n</body>",$actual);
    }
    public function test_preserves_inline_word_spaces_and_quoted_values(): void
    {
        $body='<body><span>Hello</span> <span>world</span><input   value="a  >  b" data-message="two  spaces"><img src=x /></body>';
        $actual=RapidCalcHtml178::minify($body);
        $this->assertStringContainsString('<span>Hello</span> <span>world</span>',$actual);
        $this->assertStringContainsString('value="a  >  b" data-message="two  spaces"',$actual);
        $this->assertStringContainsString('<img src=x />',$actual);
    }
    public function test_preserves_scripts_jsonld_css_and_sensitive_whitespace(): void
    {
        $parts=[
            '<script>const x = "a  b"; // keep newline'."\n".'const y=1;</script>',
            '<script type="application/ld+json">{"@context":"https://schema.org","name":"A  B"}</script>',
            '<style>.a::before { content: "a  b"; }</style>',
            '<pre>  line  1'."\n".'    line 2</pre>',
            '<textarea>  initial  text'."\n".'  more</textarea>',
            '<template><span>  original </span></template>',
            '<svg viewBox="0  0 10 10"><text> A  B </text></svg>',
            '<math><mtext>A  B</mtext></math>',
            '<title> A  B </title>',
        ];
        $html='<head>'.$parts[0].$parts[1].$parts[2].$parts[8].'</head><body>'.implode('',array_slice($parts,3,5)).'</body>';
        $actual=RapidCalcHtml178::minify($html);
        foreach ($parts as $part) $this->assertStringContainsString($part,$actual);
    }
    public function test_preserves_framework_conditional_and_nonrapidcalc_comments(): void
    {
        $html='<!--[if IE]>legacy<![endif]--><!-- ko if: ready --><!-- custom --><body>text</body>';
        $this->assertSame($html,RapidCalcHtml178::minify($html));
    }
    public function test_is_idempotent_and_handles_unicode(): void
    {
        $html='<head>  <!-- RapidCalc -->  </head><body>₹ 10 × 2 = 20 — हिन्दी</body>';
        $first=RapidCalcHtml178::minify($html);
        $this->assertSame($first,RapidCalcHtml178::minify($first));
        $this->assertStringContainsString('₹ 10 × 2 = 20 — हिन्दी',$first);
    }
    public function test_does_not_compact_literal_less_than_text(): void
    {
        $html='<body>2 <  3  and  5 >  4</body>';
        $this->assertSame($html,RapidCalcHtml178::minify($html));
    }
    public function test_nested_raw_content_and_html_self_closing_script_are_preserved(): void
    {
        $parts=[
            '<svg><svg><text>A  B</text></svg><!-- RapidCalc internal --></svg>',
            '<template><template><p>A  B</p></template><!-- RapidCalc internal --></template>',
            '<script/>const x = "A  B";<!-- RapidCalc literal --></script>',
        ];
        foreach ($parts as $html) $this->assertSame($html,RapidCalcHtml178::minify($html));
    }
    public function test_compacts_indentation_across_body_header_forms_and_footer(): void
    {
        $html="<!doctype html>\n<html>\n<head>\n<meta charset=\"utf-8\">\n</head>\n<body>\n  <header>\n    <nav>\n      <a href=\"/\">Home</a>\n      <a href=\"/guides\">Guides</a>\n    </nav>\n  </header>\n  <main>\n    <form>\n      <label>Height</label>\n      <input value=\"175\">\n    </form>\n  </main>\n  <footer>Links</footer>\n</body>\n</html>";
        $actual=RapidCalcHtml178::minify($html);
        $this->assertStringNotContainsString("\n",$actual);
        $this->assertStringContainsString('</a> <a',$actual);
        $this->assertStringContainsString('<input value="175">',$actual);
    }
    public function test_preserves_explicit_whitespace_styles_and_opt_out_regions(): void
    {
        $parts=[
            "<div style=\"white-space: pre-wrap\">\n  A\n <span>B</span>\n</div>",
            "<section data-preserve-whitespace>\n  <span>A</span>\n</section>",
            "<code>\n  A  B\n</code>",
        ];
        foreach ($parts as $html) $this->assertSame($html,RapidCalcHtml178::minify($html));
    }
}
