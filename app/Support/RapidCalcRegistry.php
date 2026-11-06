<?php
namespace App\Support;
class RapidCalcRegistry {
 public static function all(): array {return config('rapidcalc_engines',[]);}
 public static function definition(string $engine): array {return self::all()[$engine] ?? abort(404);}
 public static function viewData($page): array {
  $calculator=is_array($page)?$page:$page->toArray();
  $calculator['public_url']=RapidCalcUrl::page($calculator);
  return ['calculator'=>$calculator,'definition'=>self::definition($calculator['engine'])];
 }
}
