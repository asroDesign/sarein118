<?php
namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingImage
{
    // Only new listing uploads are transformed. Pending uploads stay private until accepted.
    public static function store($file)
    {
        $disk=Storage::disk('uploads');
        $settings=EstateSeo::settings();
        $format=$settings['ESTATE_FORMAT'] ?? 'webp';
        $mark=!empty($settings['ESTATE_MARK']);
        $size=getimagesize($file->getRealPath());
        if (!$size || $size[0]*$size[1]>16000000) throw new \RuntimeException('Invalid or oversized image');
        if (!function_exists('imagecreatefromstring') || (!$mark && $format==='original')) {
            if ($mark) throw new \RuntimeException('GD required for watermark');
            return $disk->putFile('ads',$file);
        }
        $image=imagecreatefromstring(file_get_contents($file->getRealPath()));
        if (!$image) throw new \RuntimeException('Cannot decode photo');
        if ($size['mime']==='image/jpeg' && function_exists('exif_read_data')) {
            $orientation=@exif_read_data($file->getRealPath())['Orientation'] ?? 1;
            if (isset([3=>180,6=>-90,8=>90][$orientation])) $image=imagerotate($image,[3=>180,6=>-90,8=>90][$orientation],0);
        }
        $scale=min(1,2200/max(imagesx($image),imagesy($image)));
        if ($scale<1) $image=imagescale($image,max(1,(int)round(imagesx($image)*$scale)));
        if (!imageistruecolor($image)) imagepalettetotruecolor($image);
        imagesavealpha($image,true);
        if ($mark) {
            $path=$settings['ESTATE_LOGO'] ?? null;
            $logo=$path && Storage::disk('public')->exists($path) ? Storage::disk('public')->path($path) : public_path('estate/icon-192.png');
            $stamp=imagecreatefromstring(file_get_contents($logo));
            $ratio=min(imagesx($image)*.22/imagesx($stamp),imagesy($image)*.13/imagesy($stamp));
            $w=max(1,(int)round(imagesx($stamp)*$ratio));
            $h=max(1,(int)round(imagesy($stamp)*$ratio));
            imagealphablending($image,true);
            imagecopyresampled($image,$stamp,max(0,imagesx($image)-$w-12),max(0,imagesy($image)-$h-12),0,0,$w,$h,imagesx($stamp),imagesy($stamp));
            imagedestroy($stamp);
        }
        if ($format==='original' && $size['mime']==='image/webp') $format='webp';
        if ($format==='avif' && !function_exists('imageavif')) $format='webp';
        if ($format==='original' || ($format==='webp' && !function_exists('imagewebp'))) {
            $format=$size['mime']==='image/png'?'png':'jpeg';
        }
        $encode=['jpeg'=>'imagejpeg','png'=>'imagepng','webp'=>'imagewebp','avif'=>'imageavif'][$format];
        ob_start();
        try {
            $ok=$encode($image,null,['jpeg'=>86,'png'=>6,'webp'=>82,'avif'=>65][$format]);
            $bytes=ob_get_contents();
        } finally {
            ob_end_clean();
            imagedestroy($image);
        }
        $path='ads/'.Str::random(40).'.'.$format;
        if (!$ok || !$bytes || !$disk->put($path,$bytes)) throw new \RuntimeException('Cannot store optimized photo');
        return $path;
    }
}
