<?php
namespace App\Support;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class CalculatorGroveAuthors
{
    public const BRAND = 'CalculatorGrove';

    public static function isAuthor(?User $user): bool
    {
        return CalculatorGroveAccess::role($user) === 'author';
    }

    public static function ownsOnly($query, ?User $user)
    {
        if (self::isAuthor($user)) $query->where('author_user_id', $user->getKey());
        return $query;
    }

    public static function assertAccess(?User $user, Model $article): void
    {
        if (self::isAuthor($user)) abort_unless((string)$article->author_user_id === (string)$user->getKey(),403);
    }

    public static function publicName(?User $user): ?string
    {
        $name = trim((string)$user?->public_author_name);
        return $name !== '' ? $name : null;
    }

    public static function canAssign(Request $request): bool
    {
        return CalculatorGroveAccess::role($request->user()) === 'owner' &&
            !CalculatorGroveImpersonation::active($request);
    }

    public static function eligible(User $user): bool
    {
        return CalculatorGroveAccess::allows($user,'blog') && self::publicName($user) !== null &&
            $user->public_author_slug !== null;
    }

    public static function options()
    {
        if (!self::canAssign(request())) return collect();
        // This is used only in the owner workspace; select explicit public attributes, not login/email.
        return User::query()->where('is_rapidcalc_admin',true)
            ->whereIn('admin_role',['owner','content_manager','blog_editor','author'])
            ->whereNotNull('public_author_name')->whereNotNull('public_author_slug')
            ->orderBy('public_author_name')->get(['id','public_author_name','public_author_slug']);
    }

    public static function profileRules(bool $nameRequired = false): array
    {
        return [
            'public_author_name'=>[
                $nameRequired ? 'required' : 'nullable','string','max:120',
                function($attribute,$value,$fail) {
                    if (is_string($value) && (trim($value)==='' || preg_match('/[@<>\r\n]/u',$value) ||
                        mb_strtolower(trim($value))===mb_strtolower(self::BRAND))) {
                        $fail('Use a public pen name or real display name (not an email, HTML, or the site brand).');
                    }
                },
            ],
            'public_author_bio'=>['nullable','string','max:500'],
        ];
    }

    public static function profileValues(array $validated, ?User $existing = null): array
    {
        // Omitted profile inputs from older forms preserve the existing profile.
        if (!array_key_exists('public_author_name',$validated) && !array_key_exists('public_author_bio',$validated)) return [];
        $name = array_key_exists('public_author_name',$validated)
            ? trim((string)$validated['public_author_name']) : (self::publicName($existing) ?? '');
        $bio = array_key_exists('public_author_bio',$validated)
            ? trim((string)$validated['public_author_bio']) : trim((string)$existing?->public_author_bio);
        $slug = $existing?->public_author_slug;
        if ($name !== '' && !$slug) {
            $prefix = substr(Str::slug($name) ?: 'author',0,70);
            do {
                $slug = rtrim($prefix,'-').'-'.bin2hex(random_bytes(6));
            } while (User::where('public_author_slug',$slug)->exists());
        }
        return ['public_author_name'=>$name!==''?$name:null,'public_author_bio'=>$bio!==''?$bio:null,'public_author_slug'=>$slug];
    }

    public static function assignment(Request $request, ?Model $article = null): array
    {
        // Author name is never accepted from a free-text article field.
        // During the owner's Login as user session, do not create a falsely attributed new article.
        if (!$article) abort_if(CalculatorGroveImpersonation::active($request),403,'Return to your own account before creating an article.');
        $user = $request->user();
        if ($article) self::assertAccess($user,$article);

        $choice = $request->input('author_assignment');
        if (!self::canAssign($request)) {
            abort_if($request->has('author_assignment'),403);
            $choice = $article ? 'keep' : 'auto';
        } else {
            $request->validate(['author_assignment'=>['nullable','string','max:24','regex:/^(keep|auto|brand|[1-9][0-9]{0,18})$/D']]);
            $choice = $choice ?? ($article ? 'keep' : 'auto');
        }
        if ($choice === 'keep' && $article) {
            return ['author_user_id'=>$article->author_user_id,'author_name'=>$article->author_name];
        }
        if ($choice === 'brand') return ['author_user_id'=>null,'author_name'=>null];
        if ($choice === 'auto' || $choice === 'keep') {
            // Existing accounts without an owner-configured public identity use the brand, not their login.
            if (self::eligible($user)) return ['author_user_id'=>$user->getKey(),'author_name'=>self::publicName($user)];
            if (self::isAuthor($user)) throw ValidationException::withMessages(['author_assignment'=>'Ask the owner to configure your public author profile before creating content.']);
            return ['author_user_id'=>null,'author_name'=>null];
        }
        $selected = User::find($choice);
        if (!$selected || !self::eligible($selected)) {
            throw ValidationException::withMessages(['author_assignment'=>'Select an active team member with an approved public author profile.']);
        }
        return ['author_user_id'=>$selected->getKey(),'author_name'=>self::publicName($selected)];
    }

    public static function canReview(Request $request): bool
    {
        return in_array(CalculatorGroveAccess::role($request->user()),['owner','content_manager'],true) &&
            self::publicName($request->user())!==null && !CalculatorGroveImpersonation::active($request);
    }

    public static function review(Request $request, array $assignment): array
    {
        $request->validate(['confirm_review'=>'sometimes|boolean']);
        // Saving without a new explicit confirmation clears a previous review so stale reviews cannot survive edits.
        if (!$request->boolean('confirm_review')) return ['reviewed_by_user_id'=>null,'reviewed_by_name'=>null,'reviewed_at'=>null];
        abort_unless(self::canReview($request),403);
        $user=$request->user();
        if ((string)($assignment['author_user_id']??'') === (string)$user->getKey() ||
            mb_strtolower(trim((string)($assignment['author_name']??''))) === mb_strtolower(self::publicName($user))) {
            throw ValidationException::withMessages(['confirm_review'=>'An independent review must be confirmed by a different named manager or owner.']);
        }
        return ['reviewed_by_user_id'=>$user->getKey(),'reviewed_by_name'=>self::publicName($user),'reviewed_at'=>now()];
    }

    public static function displayName(Model $article): string
    {
        $name=trim((string)$article->author_name);
        return $name!==''?$name:self::BRAND;
    }

    public static function isBrand(Model $article): bool
    {
        return mb_strtolower(self::displayName($article)) === mb_strtolower(self::BRAND);
    }

    public static function metadata(Model $article): array
    {
        $brand = self::isBrand($article);
        $name = $brand ? self::BRAND : self::displayName($article);
        $data = ['@type'=>$brand?'Organization':'Person','name'=>$name];
        if ($brand) {
            $data['url'] = route('calculatorgrove.authors.show',['slug'=>'calculatorgrove']);
        } elseif ($article->author_user_id && $article->published) {
            $profile = User::query()->whereKey($article->author_user_id)
                ->whereNotNull('public_author_name')->whereNotNull('public_author_slug')
                ->first(['id','public_author_name','public_author_slug']);
            if ($profile && self::publicName($profile) !== null) {
                $data['url'] = route('calculatorgrove.authors.show',['slug'=>$profile->public_author_slug]);
            }
        }
        // Legacy explicit names are preserved without fabricating a profile, bio or credentials.
        return $data;
    }
}
