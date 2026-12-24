<?php
namespace App\Http\Controllers;

use App\Models\CalculatorGrovePost;
use App\Models\RapidCalcGuide;
use App\Models\User;
use App\Support\CalculatorGroveAuthors as Authors;

class CalculatorGroveAuthorController extends Controller
{
    public function show(string $slug)
    {
        $posts=CalculatorGrovePost::query()->where('published',true);
        $guides=RapidCalcGuide::query()->where('published',true);
        $brand=$slug==='calculatorgrove';
        if ($brand) {
            $name=Authors::BRAND;
            $bio='CalculatorGrove provides practical calculators, worked examples and educational resources.';
            foreach ([$posts,$guides] as $query) {
                $query->where(function($q) {
                    $q->whereNull('author_name')->orWhereRaw('TRIM(author_name) = ?', [''])
                        ->orWhereRaw('LOWER(TRIM(author_name)) = ?', [mb_strtolower(Authors::BRAND)]);
                });
            }
        } else {
            // Expose public profile data only, even for a retired/disabled author with published work.
            $profile=User::where('public_author_slug',$slug)->whereNotNull('public_author_name')
                ->firstOrFail(['id','public_author_name','public_author_bio','public_author_slug']);
            abort_if(Authors::publicName($profile)===null,404);
            $name=Authors::publicName($profile);
            $bio=$profile->public_author_bio;
            $posts->where('author_user_id',$profile->id);
            $guides->where('author_user_id',$profile->id);
            // Private staff with only drafts never have a public profile page.
            abort_unless((clone $posts)->exists() || (clone $guides)->exists(),404);
        }
        $posts=$posts->orderByDesc('published_at')->orderByDesc('id')->paginate(12,['*'],'blogs')->withQueryString();
        $guides=$guides->orderByDesc('published_at')->orderByDesc('id')->paginate(12,['*'],'guides')->withQueryString();
        $canonicalUrl=route('calculatorgrove.authors.show',['slug'=>$slug]);
        $forceNoindex=$posts->isEmpty()&&$guides->isEmpty();
        if ($posts->currentPage()>1 || $guides->currentPage()>1) $forceNoindex=true;
        return view('authors.show',compact('name','bio','brand','posts','guides','canonicalUrl','forceNoindex'));
    }
}
