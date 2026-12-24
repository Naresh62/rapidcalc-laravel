<?php
namespace App\Support;
use App\Models\RapidCalcPage;
class RapidCalcSilos {
 public const CATEGORIES=[
 // RapidCalc eight categories V64
 'construction'=>['label'=>"Construction",'description'=>"Estimate concrete, materials and quantities for building projects.",'intro'=>"Choose a materials calculator, confirm dimensions and units, and allow separately for site conditions and waste."],
 'converters'=>['label'=>"Converters",'description'=>"Convert length, mass, temperature and other units with explicit definitions.",'intro'=>"Select the input and output units. Check whether a conversion is linear or uses an offset, as temperature conversions do."],
 'science'=>['label'=>"Science",'description'=>"Explore physics and chemistry calculations with formulas and clear units.",'intro'=>"Start with density, mass and volume. Use consistent measurements and read the formula and assumptions shown with each result."],
 'sports'=>['label'=>"Sports",'description'=>"Calculate pace, time, distance and performance measurements.",'intro'=>"Use pace and distance tools to compare arithmetic scenarios. Results describe entered values and do not prescribe training or predict fitness."],

 'finance'=>['label'=>'Finance','description'=>'Plan payments, compare borrowing costs, project savings and understand everyday money decisions.','intro'=>'Start with a loan or mortgage calculator for repayment estimates, explore savings and investment tools for growth projections, or use shopping and business calculators to compare prices and margins. Check the assumptions and worked examples before using a result.'],
 'math'=>['label'=>'Math','description'=>'Work through ratios, percentages, geometry and numerical calculations with clear methods.','intro'=>'Choose a number tool for ratios and percentages, a geometry calculator for lengths, area or volume, or a study tool for grades and statistics. Enter the required values and units, then use the formulas and examples to understand the result.'],
 'health'=>['label'=>'Health & Fitness','description'=>'Explore health and fitness estimates with clear inputs and explained assumptions.','intro'=>'Use these tools to understand general fitness and health measurements. Estimates depend on the formula, inputs and population assumptions; they are educational tools and do not replace individual clinical advice. Read each calculator’s limitations.'],
 'everyday'=>['label'=>'Everyday life','description'=>'Solve practical questions about dates, time, age, travel and everyday measurements.','intro'=>'Find elapsed time or date intervals, calculate age, and solve practical measurement and travel questions. Choose the tool matching your task, confirm its units and date conventions, and follow the steps shown with the result.']];
 public static function category($page): string {
  $category=$page['category']??'';$engine=$page['engine']??'';
  $mapped=['concrete-volume'=>'construction','length-converter'=>'converters','weight-converter'=>'converters','temperature'=>'converters','density'=>'science','pace'=>'sports'];
  if(isset($mapped[$engine])) return $mapped[$engine];
  if(in_array($category,['construction','converters','science','sports'],true)) return $category;
  if(in_array($category,['finance','health'],true))return $category;
  return $category==='math'||in_array($engine,['ratio','percentage','fraction','area','volume','perimeter','pythagorean','pythagorean-theorem','slope','statistics','standard-deviation','gcf','lcm','factor','algebra','proportion','scientific','grade','gpa','average','weighted-average','percentage-change'],true)?'math':'everyday';
 }
 public static function url(string $key): string {return rtrim(route('rapidcalc.category',['category'=>$key]),'/').'/';}
 public static function groups(): array {
  $key='_rapidcalc_silo_groups';if(request()->attributes->has($key))return request()->attributes->get($key);
  $groups=[];foreach(self::CATEGORIES as $slug=>$info)$groups[$slug]=[...$info,'items'=>collect()];
  foreach(RapidCalcPage::where('published',true)->orderBy('title')->get(['id','title','description','slug','category','engine','public_path','published','updated_at']) as $page)$groups[self::category($page)]['items']->push($page);
  request()->attributes->set($key,$groups);return $groups;
 }
 public static function family(string $engine): string {
  foreach(['borrowing'=>['loan','mortgage','auto-loan','loan-payoff','credit-card-payoff','rent-vs-buy'],'growth'=>['compound','sip-growth','retirement-growth','savings-goal','simple-interest','apy','inflation'],'business'=>['cagr','roi','npv','irr','payback-period','profit-margin','break-even'],'shopping'=>['discount','tip','sales-tax','unit-price'],'geometry'=>['area','volume','perimeter','slope','pythagorean'],'dates'=>['age','time','date-difference','speed-distance-time']] as $group=>$engines)if(in_array($engine,$engines,true))return $group;
  return $engine;
 }
 public const TOPICS=[
 'finance'=>[
 'loans'=>['Loans','Compare loan payments, borrowing costs and repayment options.',['loan','mortgage','auto-loan','loan-payoff','credit-card-payoff']],
 'savings-investments'=>['Savings & investments','Explore savings targets, investment growth and returns.',['compound','compound-interest','sip','sip-growth','retirement','retirement-growth','savings-goal','simple-interest','apy','cagr','roi']],
 'business'=>['Business','Estimate business margins, cash flows and investment outcomes.',['npv','irr','payback-period','profit-margin','break-even']],
 'shopping-tax'=>['Shopping & tax','Calculate discounts, tips, prices and sales tax.',['discount','tip','sales-tax','unit-price']],
 'money-planning'=>['Money planning','Explore inflation, salary and housing comparisons.',['inflation','salary','rent-vs-buy']]],
 'math'=>[
 'geometry'=>['Geometry','Calculate dimensions and measurements of common shapes.',['area','volume','perimeter','slope','pythagorean','pythagorean-theorem']],
 'numbers'=>['Numbers & fractions','Work with fractions, ratios, factors and percentages.',['ratio','proportion','percentage','percentage-change','fraction','gcf','lcm','factor','algebra','scientific']],
 'statistics'=>['Statistics','Summarize data and understand averages and variation.',['average','weighted-average','statistics','standard-deviation']],
 'grades'=>['Grades & study','Calculate grades and academic averages.',['grade','gpa']]],
 'everyday'=>['dates-time'=>['Dates & time','Calculate age, elapsed time and date differences.',['age','time','date-difference','hours','time-card']], 'travel'=>['Travel','Work with speed, distance and journey estimates.',['speed-distance-time','speed','distance','fuel-cost']]],
 'health'=>[]];
 public static function topic($page): ?string {
  foreach(self::TOPICS[self::category($page)]??[] as $key=>$info)if(in_array($page['engine']??'', $info[2],true))return $key;
  return null;
 }
 public static function topicUrl(string $category,string $topic): string {return rtrim(route('rapidcalc.subcategory',compact('category','topic')),'/').'/';}
 public static function topics(string $category): array {
  $result=[];foreach(self::TOPICS[$category]??[] as $key=>$info){$items=self::groups()[$category]['items']->filter(fn($page)=>self::topic($page)===$key);if($items->isNotEmpty())$result[$key]=['label'=>$info[0],'description'=>$info[1],'intro'=>$info[1].' Choose a tool below and check its assumptions and worked examples.','items'=>$items];}return $result;
 }
 public static function related(array $page){$items=self::groups()[self::category($page)]['items']->reject(fn($p)=>$p->slug===$page['slug']);$family=self::family($page['engine']);return $items->sortBy(fn($p)=>self::family($p->engine)===$family?0:1)->take(6);}
}
