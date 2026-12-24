<?php
namespace App\Support;
/** Conservative transport minifier: no body text or raw-element rewriting. */
final class RapidCalcHtml178
{
    private const RAW = ['script','style','pre','code','kbd','samp','textarea','template','svg','math','xmp','title','noscript','plaintext'];
    public static function minify(string $html): string
    {
        $out=''; $text=''; $i=0; $length=strlen($html); $inHead=false;
        while ($i<$length) {
            if (substr($html,$i,4)==='<!--') {
                $end=strpos($html,'-->',$i+4);
                if ($end===false) { $out.=self::text($text,$inHead).substr($html,$i); $text=''; break; }
                $comment=substr($html,$i,$end+3-$i);
                // Removed comments do not split a text run. In particular, two
                // indentation gaps separated by a version comment become one gap.
                if (!preg_match('~^<!--\s*/?\s*RapidCalc\b~i',$comment)) {
                    $out.=self::text($text,$inHead).$comment; $text='';
                }
                $i=$end+3; continue;
            }
            if ($html[$i]!=='<') {
                $end=strpos($html,'<',$i); if ($end===false) $end=$length;
                $text.=substr($html,$i,$end-$i); $i=$end; continue;
            }
            $out.=self::text($text,$inHead); $text='';
            $end=self::tagEnd($html,$i);
            if ($end===null) { $out.=substr($html,$i); break; }
            $tag=substr($html,$i,$end+1-$i);
            $open=preg_match('~^<([a-z][a-z0-9:-]*)\b~i',$tag,$match);
            $name=$open ? strtolower($match[1]) : '';
            $preserve=str_contains(strtolower($tag),'data-preserve-whitespace');
            if (preg_match('~\bstyle\s*=\s*(["\'])(.*?)\1~is',$tag,$inlineStyle) && preg_match('~white-space\s*:\s*(?:pre(?:-wrap|-line)?|break-spaces)~i',$inlineStyle[2])) $preserve=true;
            $void=in_array($name,['area','base','br','col','embed','hr','img','input','link','meta','param','source','track','wbr'],true);
            if ($open && !$void && (in_array($name,self::RAW,true) || $preserve) && !(in_array($name,['svg','math'],true) && preg_match('~/\s*>$~',$tag))) {
                $finish=self::rawEnd($html,$name,$end+1,$preserve);
                if ($finish===null) { $out.=substr($html,$i); break; }
                $out.=substr($html,$i,$finish-$i); $i=$finish; continue;
            }
            if (preg_match('~^<head(?:\s|>)~i',$tag)) $inHead=true;
            if (preg_match('~^</head\s*>~i',$tag)) $inHead=false;
            $valid=preg_match('~^</?[a-z][a-z0-9:-]*(?:\s|/?>)|^<!doctype\b~i',$tag);
            $out.=($valid ? self::compactTag($tag) : $tag); $i=$end+1;
        }
        return $out.self::text($text,$inHead);
    }
    private static function text(string $text,bool $inHead): string
    {
        if ($text==='') return '';
        if (strspn($text," \t\r\n\f")===strlen($text)) return $inHead ? '' : ' ';
        return $text;
    }
    private static function rawEnd(string $html,string $name,int $start,bool $balanced=false): ?int
    {
        if ($name==='plaintext') return strlen($html);
        if (!$balanced && !in_array($name,['svg','math','template'],true)) {
            if (!preg_match('~</'.preg_quote($name,'~').'\s*>~i',$html,$close,PREG_OFFSET_CAPTURE,$start)) return null;
            return $close[0][1]+strlen($close[0][0]);
        }
        $depth=1; $cursor=$start; $length=strlen($html);
        while ($cursor<$length && ($pos=strpos($html,'<',$cursor))!==false) {
            if (substr($html,$pos,4)==='<!--') {
                $end=strpos($html,'-->',$pos+4); if ($end===false) return null;
                $cursor=$end+3; continue;
            }
            $end=self::tagEnd($html,$pos); if ($end===null) return null;
            $tag=substr($html,$pos,$end+1-$pos); $cursor=$end+1;
            if (!preg_match('~^<(/?)([a-z][a-z0-9:-]*)\b~i',$tag,$match)) continue;
            $child=strtolower($match[2]); $closing=$match[1]==='/';
            $selfClosing=in_array($child,['svg','math'],true) && preg_match('~/\s*>$~',$tag);
            if ($child===$name) {
                if ($closing) $depth--; elseif (!$selfClosing) $depth++;
                if ($depth===0) return $cursor;
            } elseif (!$closing && !$selfClosing && in_array($child,self::RAW,true)) {
                $finish=self::rawEnd($html,$child,$cursor); if ($finish===null) return null;
                $cursor=$finish;
            }
        }
        return null;
    }
    private static function tagEnd(string $html,int $start): ?int
    {
        $quote=null; $length=strlen($html);
        for ($j=$start+1;$j<$length;$j++) {
            $char=$html[$j];
            if ($quote!==null) { if ($char===$quote) $quote=null; }
            elseif ($char==='"' || $char==="'") $quote=$char;
            elseif ($char==='>') return $j;
        }
        return null;
    }
    private static function compactTag(string $tag): string
    {
        $out=''; $quote=null; $space=false;
        for ($j=0,$n=strlen($tag);$j<$n;$j++) {
            $char=$tag[$j];
            if ($quote!==null) { $out.=$char; if ($char===$quote) $quote=null; continue; }
            if ($char==='"' || $char==="'") { $quote=$char; $out.=$char; $space=false; }
            elseif (str_contains(" \t\r\n\f",$char)) { if (!$space) $out.=' '; $space=true; }
            else { $out.=$char; $space=false; }
        }
        return $out;
    }
}
