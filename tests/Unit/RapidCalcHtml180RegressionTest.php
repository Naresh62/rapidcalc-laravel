<?php
namespace Tests\Unit;
use App\Support\RapidCalcHtml178;
use PHPUnit\Framework\TestCase;
final class RapidCalcHtml180RegressionTest extends TestCase
{
    private function stable(string $html): string
    {
        $first=RapidCalcHtml178::minify($html);
        $this->assertSame($first,RapidCalcHtml178::minify($first));
        $this->assertSame($first,RapidCalcHtml178::minify(RapidCalcHtml178::minify($first)));
        return $first;
    }
    public function test_comment_between_body_indentation_does_not_create_a_double_gap(): void
    {
        $html="<body><nav>Home</nav>\n  <!-- RapidCalc preferences -->\n  <div>Settings</div></body>";
        $this->assertSame('<body><nav>Home</nav> <div>Settings</div></body>',$this->stable($html));
    }
    public function test_multiple_removed_markers_form_one_indentation_gap(): void
    {
        $html="<body><div>A</div>\n<!-- RapidCalc A -->\n\t<!-- /RapidCalc A -->\n <div>B</div>\n</body>";
        $this->assertSame('<body><div>A</div> <div>B</div> </body>',$this->stable($html));
    }
    public function test_significant_text_on_both_sides_of_comment_is_preserved(): void
    {
        $this->assertSame('<p>Alpha  Beta</p>',$this->stable('<p>Alpha <!-- RapidCalc marker --> Beta</p>'));
        $this->assertSame('<p>AlphaBeta</p>',$this->stable('<p>Alpha<!-- RapidCalc marker -->Beta</p>'));
    }
    public function test_inline_word_separator_survives_removed_marker(): void
    {
        $html="<span>One</span>\n<!-- RapidCalc marker -->\n<span>two</span>";
        $this->assertSame('<span>One</span> <span>two</span>',$this->stable($html));
    }
    public function test_head_markers_and_whitespace_are_stable(): void
    {
        $html="<!doctype html>\n<html>\n<head>\n<!-- RapidCalc A -->\n<meta charset=\"utf-8\">\n<!-- /RapidCalc A -->\n</head>\n<body>A</body>\n</html>\n";
        $this->assertSame('<!doctype html> <html> <head><meta charset="utf-8"></head> <body>A</body> </html> ',$this->stable($html));
    }
    public function test_protected_content_and_attribute_values_stay_unchanged(): void
    {
        $raw="<script>const x = '<div>  <span>'; // keep\nconst marker='<!-- RapidCalc literal -->';</script><style>\n.a::before{content:'A  B'}\n</style><pre>\n  A  B\n</pre><textarea>\n  A\n</textarea><svg><svg><text>A  B</text></svg><!-- RapidCalc internal --></svg>";
        $this->assertSame($raw,$this->stable($raw));
        $this->assertSame('<input value="A  B">',$this->stable('<input value="A  B">'));
    }
    public function test_kept_framework_comments_remain_stable(): void
    {
        $html="<body>\n<!-- ko if: ready -->\n<div>A</div>\n<!-- /ko -->\n</body>";
        $this->assertStringContainsString('<!-- ko if: ready -->',$this->stable($html));
    }
    public function test_malformed_tail_is_preserved_without_repeated_changes(): void
    {
        $this->assertStringContainsString('<!-- unfinished',$this->stable("<body>\n<!-- unfinished"));
        $this->assertStringContainsString('<script> // unfinished',$this->stable("<body>\n<script> // unfinished"));
    }
}
