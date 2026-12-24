<?php
namespace App\Http\Controllers;
use App\Support\RapidCalcSilos;
class RapidCalcCategoryController extends Controller {
 public function show(string $category){abort_unless(array_key_exists($category,RapidCalcSilos::CATEGORIES),404);$group=RapidCalcSilos::groups()[$category];abort_if($group['items']->isEmpty(),404);return view('categories.show',['categoryKey'=>$category,'group'=>$group,'canonicalUrl'=>RapidCalcSilos::url($category)]);}
 public function topic(string $category,string $topic){$topics=RapidCalcSilos::topics($category);abort_unless(isset($topics[$topic]),404);return view('categories.show',['categoryKey'=>$category,'topicKey'=>$topic,'group'=>$topics[$topic],'canonicalUrl'=>RapidCalcSilos::topicUrl($category,$topic)]);}
}
