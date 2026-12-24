<?php
namespace Tests\Unit;
use App\Support\RapidCalcPageCss183;
use PHPUnit\Framework\TestCase;
final class RapidCalcPageCss183Test extends TestCase
{
    private string $root;
    protected function setUp(): void
    {
        parent::setUp();
        $this->root=sys_get_temp_dir().'/rc-css183-'.bin2hex(random_bytes(8));
        mkdir($this->root.'/assets/css',0777,true);
        mkdir($this->root.'/build/rapidcalc-page-css',0777,true);
        $entries=[];
        foreach(['a'=>'a{color:red}', 'b'=>'b{color:blue}', 'c'=>'c{color:green}'] as $key=>$css){
            $path='assets/css/'.$key.'.css';file_put_contents($this->root.'/'.$path,$css);
            $sha=hash('sha256',$css);$name='fragment-'.$sha.'.css';
            file_put_contents($this->root.'/build/rapidcalc-page-css/'.$name,$css);
            $entries[$path]=['file'=>$name,'sourceSha256'=>$sha,'sha256'=>$sha];
        }
        file_put_contents($this->root.'/build/rapidcalc-page-css/registry.json',json_encode(['version'=>183,'entries'=>$entries]));
    }
    protected function tearDown(): void
    {
        $it=new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($this->root,\FilesystemIterator::SKIP_DOTS),\RecursiveIteratorIterator::CHILD_FIRST);
        foreach($it as $p){$p->isDir()?rmdir($p->getPathname()):unlink($p->getPathname());}
        rmdir($this->root);parent::tearDown();
    }
    private function link(string $name,string $extra=''):string{return '<link rel="stylesheet" href="https://example.test/assets/css/'.$name.'.css?v=1"'.$extra.'>';}
    private function runCss(string $html):string{return RapidCalcPageCss183::combine($html,$this->root,'https://example.test');}
    public function test_order_and_provenance_are_retained_and_output_is_idempotent():void
    {
        $out=$this->runCss($this->link('a').$this->link('b'));
        $this->assertSame(1,substr_count($out,'<link'));
        $this->assertStringContainsString('assets/css/a.css assets/css/b.css',$out);
        preg_match('~/build/rapidcalc-page-css/(page-[a-f0-9]+\.css)~',$out,$m);
        $this->assertSame("a{color:red}\nb{color:blue}\n",file_get_contents($this->root.'/build/rapidcalc-page-css/'.$m[1]));
        $this->assertSame($out,$this->runCss($out));
    }
    public function test_inline_styles_and_blocking_scripts_are_boundaries():void
    {
        foreach(['<style>a{color:purple}</style>','<script>window.x=1</script>'] as $barrier){
            $html=$this->link('a').$barrier.$this->link('b');
            $this->assertSame($html,$this->runCss($html));
        }
    }
    public function test_scripts_and_json_are_not_rewritten():void
    {
        $script='<script defer src="/ui.js"></script><script type="application/ld+json">{"url":"<link>"}</script>';
        $out=$this->runCss($this->link('a').$script.$this->link('b'));
        $this->assertSame(1,substr_count($out,'<link rel='));
        $this->assertStringContainsString($script,$out);
    }
    public function test_special_attributes_media_and_external_styles_are_preserved():void
    {
        foreach([' integrity="abc"',' media="print"',' disabled',' title="alternate"',' nonce="xyz"'] as $extra){
            $html=$this->link('a').$this->link('b',$extra);$this->assertSame($html,$this->runCss($html));
        }
        $html=$this->link('a').'<link rel="stylesheet" href="https://other.test/assets/css/c.css">'.$this->link('b');
        $this->assertSame($html,$this->runCss($html));
    }
    public function test_changed_source_and_missing_fragment_fail_open():void
    {
        $html=$this->link('a').$this->link('b');
        file_put_contents($this->root.'/assets/css/a.css','a{color:black}');
        $this->assertSame($html,$this->runCss($html));
        unlink($this->root.'/build/rapidcalc-page-css/registry.json');
        $this->assertSame($html,$this->runCss($html));
    }
    public function test_subdirectory_asset_base_is_supported():void
    {
        $html=str_replace('example.test/','example.test/site/',$this->link('a').$this->link('b'));
        $out=RapidCalcPageCss183::combine($html,$this->root,'https://example.test/site');
        $this->assertStringContainsString('https://example.test/site/build/rapidcalc-page-css/page-',$out);
    }
}
