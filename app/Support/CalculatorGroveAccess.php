<?php
namespace App\Support;
use App\Models\User;
final class CalculatorGroveAccess {
    public const ROLES=['owner'=>'Owner','content_manager'=>'Content manager','calculator_editor'=>'Calculator editor','blog_editor'=>'Blog editor','author'=>'Author (own publishing)'];
    public const TEAM_ROLES=['content_manager'=>'Content manager','calculator_editor'=>'Calculator editor','blog_editor'=>'Blog editor','author'=>'Author (own publishing)'];
    private const GRANTS=[
        'content_manager'=>['calculators','calculators.publish','guides','guides.publish','blog','blog.publish'],
        'calculator_editor'=>['calculators'],
        'blog_editor'=>['blog','guides'],
        'author'=>['blog','blog.publish','guides','guides.publish'],
    ];
    public static function role(?User $user): ?string {
        if(!$user || !(bool)$user->getRawOriginal('is_rapidcalc_admin'))return null;
        $role=$user->getRawOriginal('admin_role');
        return is_string($role)&&isset(self::ROLES[$role])?$role:null;
    }
    public static function allows(?User $user,string $ability): bool {
        $role=self::role($user);
        return $role!==null && ($role==='owner'||$ability==='account'||in_array($ability,self::GRANTS[$role]??[],true));
    }
    public static function routeAbility(?string $name,?string $kind=null): ?string {
        if(in_array($name,['rapidcalc.admin.index','rapidcalc.admin.logout','rapidcalc.admin.account','rapidcalc.admin.account.password','rapidcalc.admin.account.author','rapidcalc.admin.impersonation.stop'],true))return 'account';
        if($name==='rapidcalc.admin.library.bulk')return match($kind){'pages'=>'calculators.publish','guides'=>'guides.publish',default=>null};
        if(in_array($name,['rapidcalc.admin.create','rapidcalc.admin.store','rapidcalc.admin.edit','rapidcalc.admin.update','rapidcalc.admin.preview'],true))return 'calculators';
        if(str_starts_with((string)$name,'rapidcalc.admin.guides.'))return 'guides';
        if(str_starts_with((string)$name,'rapidcalc.admin.blog.'))return 'blog';
        if(str_starts_with((string)$name,'rapidcalc.admin.users.'))return 'users';
        if($name==='rapidcalc.admin.activity')return 'activity';
        if(str_starts_with((string)$name,'rapidcalc.admin.ads.'))return 'ads';
        if(in_array($name,['rapidcalc.support.index','rapidcalc.support.show','rapidcalc.support.update'],true))return 'support';
        return null;
    }
}
