<?php
namespace App\Support;

final class RapidCalcDemoAds190
{
    private static function path():string
    {
        return config('rapidcalc_demo_ads190.flag_path') ?: storage_path('app/rapidcalc-demo-ads189.enabled');
    }
    public static function enabled():bool
    {
        // Keep existing ad tests isolated from the real site's demo flag.
        if(app()->environment('testing') && !config('rapidcalc_demo_ads190.flag_path')) return (bool)config('rapidcalc_demo_ads189.enabled',false);
        $path=self::path();clearstatcache(true,$path);return is_file($path);
    }
    private static function openLock()
    {
        $path=self::path();$dir=dirname($path);
        if(!is_dir($dir) && !@mkdir($dir,0755,true) && !is_dir($dir))throw new \RuntimeException('Demo storage unavailable');
        $lock=@fopen($path.'.admin-lock','c+');
        if($lock===false)throw new \RuntimeException('Demo lock unavailable');
        return $lock;
    }
    private static function state($lock):array
    {
        $path=self::path();clearstatcache(true,$path);$enabled=is_file($path);
        $contents=$enabled?@file_get_contents($path):'';
        if($contents===false)throw new \RuntimeException('Demo flag unreadable');
        rewind($lock);$revision=stream_get_contents($lock);
        if($revision===false)throw new \RuntimeException('Demo revision unreadable');
        return ['enabled'=>$enabled,'version'=>hash('sha256',($enabled?'on:':'off:').hash('sha256',$contents).'|'.$revision),'available'=>true];
    }
    public static function snapshot():array
    {
        $lock=null;
        try{
            $lock=self::openLock();if(!flock($lock,LOCK_SH))throw new \RuntimeException('Demo lock failed');
            return self::state($lock);
        }catch(\RuntimeException $error){
            report($error);return ['enabled'=>self::enabled(),'version'=>'','available'=>false];
        }finally{if(is_resource($lock)){flock($lock,LOCK_UN);fclose($lock);}}
    }
    public static function setEnabled(bool $enabled,string $expected):void
    {
        $lock=self::openLock();$temp=null;
        try{
            if(!flock($lock,LOCK_EX))throw new \RuntimeException('Demo lock failed');
            $current=self::state($lock);
            if(!hash_equals($current['version'],$expected))throw new \UnexpectedValueException('stale demo form');
            $path=self::path();$nonce=bin2hex(random_bytes(16));
            if($enabled){
                $temp=@tempnam(dirname($path),'.demo190-');$value="enabled\n".$nonce."\n";
                if($temp===false || @file_put_contents($temp,$value,LOCK_EX)!==strlen($value))throw new \RuntimeException('Demo flag write failed');
                @chmod($temp,0644);
            }
            rewind($lock);
            if(!ftruncate($lock,0) || fwrite($lock,$nonce)!==strlen($nonce) || !fflush($lock))throw new \RuntimeException('Demo revision write failed');
            if($enabled){
                if(!@rename($temp,$path))throw new \RuntimeException('Demo flag commit failed');
                $temp=null;
            }elseif(is_file($path) && !@unlink($path))throw new \RuntimeException('Demo flag removal failed');
            clearstatcache(true,$path);
        }finally{
            if(is_string($temp) && is_file($temp))@unlink($temp);
            flock($lock,LOCK_UN);fclose($lock);
        }
    }
}
