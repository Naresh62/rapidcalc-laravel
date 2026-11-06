<?php
namespace App\Support;
class RapidCalcUrl {
 public static function path(string $category,string $slug): string {
  return '/'.($slug==='ratio-calculator'?'utility':$category).'/'.$slug.'/';
 }
 public static function for(string $category,string $slug): string {return rtrim(url(self::path($category,$slug)),'/').'/';}
 public static function page($page): string {
  $path=$page['public_path'] ?? self::path($page['category'],$page['slug']);
  return rtrim(url($path),'/').'/';
 }
}
