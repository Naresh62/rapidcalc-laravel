<?php
namespace Tests\Feature;
use Tests\TestCase;
class RapidCalcFaqRenderingTest extends TestCase {
 public function test_same_line_and_multiline_questions_render_as_accordions(): void {
  $calculator=['sections'=>[['heading'=>'Frequently asked questions','body'=>"Can I use any triangle? No, right triangles only.\n\nWhich side is c?\nThe longest side.\n\nQuestion with no answer?"]]];
  $html=view('calculators.guide',compact('calculator'))->render();
  $this->assertSame(2,substr_count($html,'<details class="rc-faq">'));
  $this->assertStringContainsString('<summary>Can I use any triangle?</summary>',$html);
  $this->assertStringContainsString('No, right triangles only.',$html);
  $this->assertStringContainsString('Question with no answer?',$html);
 }
 public function test_faq_text_is_escaped_and_other_sections_keep_their_layout(): void {
  $calculator=['sections'=>[['heading'=>'FAQ','body'=>'Can <script>alert(1)</script> run? No, <b>text</b> stays escaped.'],['heading'=>'Example','body'=>'Is this an example? Yes.']]];
  $html=view('calculators.guide',compact('calculator'))->render();
  $this->assertStringNotContainsString('<script>',$html);
  $this->assertStringNotContainsString('<b>text</b>',$html);
  $this->assertStringContainsString('&lt;script&gt;',$html);
  $this->assertSame(1,substr_count($html,'<details class="rc-faq">'));
  $this->assertStringContainsString('rc-guide-example',$html);
 }
 public function test_article_faq_accepts_same_line_answer(): void {
  $html=view('guides.blocks',['sectionKind'=>'faq','sectionBody'=>"Does this work? Yes, in an article too.\n\nWhat about line breaks?\nAlso supported."])->render();
  $this->assertSame(2,substr_count($html,'<details class="article-faq">'));
  $this->assertStringContainsString('<summary>Does this work?</summary>',$html);
 }
}
