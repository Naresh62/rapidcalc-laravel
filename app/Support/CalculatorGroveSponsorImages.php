<?php
namespace App\Support;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
/** Only freshly encoded, local raster WebP files are served publicly. */
final class CalculatorGroveSponsorImages {
    private const DIRECTORY='assets/sponsor-banners';
    public static function validPath(?string $path): bool {
        return is_string($path)&&preg_match('~\Aassets/sponsor-banners/[a-f0-9]{40}\.webp\z~',$path)===1&&is_file(public_path($path));
    }
    public static function save(UploadedFile $upload,string $field): array {
        $error=fn($message)=>ValidationException::withMessages([$field=>$message]);
        if(!$upload->isValid()||$upload->getSize()>3*1024*1024)throw $error('Upload a raster image no larger than 3 MB.');
        if(!function_exists('imagecreatefromstring')||!function_exists('imagewebp'))throw $error('The server requires GD with WebP support for image uploads.');
        $source=$upload->getRealPath();
        $size=$source?@getimagesize($source):false;
        if(!$size||!in_array($size[2],[IMAGETYPE_JPEG,IMAGETYPE_PNG,IMAGETYPE_WEBP,IMAGETYPE_AVIF],true)
            ||$size[0]<200||$size[1]<40||$size[0]>2000||$size[1]>1500||$size[0]*$size[1]>3000000)
            throw $error('Use JPG, PNG, WebP or supported AVIF, 200–2000 px wide and 40–1500 px high (up to 3 megapixels).');
        $bytes=file_get_contents($source);
        $image=$bytes===false?false:@imagecreatefromstring($bytes);
        if(!$image)throw $error('Image decoding failed. Try PNG or JPEG.');
        $dir=public_path(self::DIRECTORY);
        $name=bin2hex(random_bytes(20)).'.webp';
        $temp=null;
        try{
            if(!is_dir($dir)&&!@mkdir($dir,0755,true)&&!is_dir($dir))throw $error('Banner storage is unavailable.');
            $temp=@tempnam($dir,'.encode-');
            if($temp===false)throw $error('Banner folder is not writable.');
            if(!imageistruecolor($image))imagepalettetotruecolor($image);
            imagealphablending($image,false);imagesavealpha($image,true);
            $encoded=@imagewebp($image,$temp,82);
            $encodedSize=$encoded?@getimagesize($temp):false;
            if(!$encoded||!$encodedSize||filesize($temp)>1024*1024||$encodedSize[2]!==IMAGETYPE_WEBP)
                throw $error('Image optimization failed or the optimized image is too large. Use a simpler or smaller banner.');
            if(!@chmod($temp,0644)||!@rename($temp,$dir.'/'.$name))throw $error('Cannot save the optimized banner.');
            $temp=null;
            return ['path'=>self::DIRECTORY.'/'.$name,'width'=>imagesx($image),'height'=>imagesy($image)];
        }finally{
            if(is_string($temp)&&is_file($temp))@unlink($temp);
            imagedestroy($image);
        }
    }
}
