<?php $blocks=preg_split('/\R\s*\R/u',trim($sectionBody),-1,PREG_SPLIT_NO_EMPTY); ?>
@foreach($blocks as $block)
 <?php
 $lines=preg_split('/\R/u',$block);
 $isQuestion=$sectionKind==='faq'&&count($lines)>1&&str_ends_with(trim($lines[0]),'?');
 $isDefinitionList=count($lines)>=2;
 foreach($lines as $line){if(!preg_match('/^([^:]{1,70}):\s*(.+)$/u',trim($line)))$isDefinitionList=false;}
 $isFormula=count($lines)===1&&str_contains($block,'=')&&mb_strlen($block)<220;
 $isNumbered=count($lines)>1;
 foreach($lines as $line){if(!preg_match('/^\d+[.)]\s+/u',trim($line)))$isNumbered=false;}
 ?>
 @if($isQuestion)
 <?php $question=array_shift($lines); ?>
 <details class="article-faq"><summary>{{ $question }}</summary><div><p>{{ implode("\n",$lines) }}</p></div></details>
 @elseif($isDefinitionList)
 <dl class="article-values">@foreach($lines as $line)<?php [$label,$value]=explode(':',$line,2); ?><div><dt>{{ trim($label) }}</dt><dd>{{ trim($value) }}</dd></div>@endforeach</dl>
 @elseif($isFormula)
 <div class="article-formula"><span>FORMULA / CALCULATION</span><p>{{ $block }}</p></div>
 @elseif($isNumbered)
 <ol class="article-steps">@foreach($lines as $line)<li>{{ preg_replace('/^\d+[.)]\s+/u','',trim($line)) }}</li>@endforeach</ol>
 @else
 <p>{{ $block }}</p>
 @endif
@endforeach
