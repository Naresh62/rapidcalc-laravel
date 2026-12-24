<?php
namespace App\Support;
class RapidCalcUrl {
 public static function path(string $category,string $slug): string { return '/'.$slug.'/'; }
 public static function for(string $category,string $slug): string { return rtrim(url(self::path($category,$slug)),'/').'/'; }
 public static function page($page): string { return self::for($page['category'],$page['slug']); }
 public static function reserved(): array { return ['contact-us','report-a-bug','about-us','privacy-policy','disclaimer','editorial-policy','terms-of-use','everyday','admin','guides','blog','math','utility','finance','health','login','logout','register','up','api','storage','build','assets','construction','converters','science','sports']; }
}
