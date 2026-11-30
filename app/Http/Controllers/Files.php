<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use Image;
use Storage;

class Files extends Controller
{
    //
    public static function saveProductGalleryImages($product_id, $slug ,$gallery)
    {
        foreach($gallery as $k => $file){
            // $ext = $file->extension();
            // $url = $file->storeAs('gallery', $slug."-".$i.".".$ext);

            Image::make($file)->widen(640)->insert(storage_path().'/app/watermark.png', 'bottom-right', 0, 0)->crop(640,640)->encode('webp')->save(storage_path().'/app/gallery/'.$slug.'-'.$k.'.webp', 85);
            Image::make($file)->widen(150)->crop(150,150)->encode('webp')->save(storage_path().'/app/thumbnails/'.$slug.'-'.$k.'.webp', 85);
            $data[$k]['image_link'] = "gallery/$slug-$k.webp";
            $data[$k]['is_product'] = "1";
            $data[$k]['product_id'] = $product_id;
        }
        $qu = Gallery::insert($data);
        if($qu){
            return true;
        }else{
            return false;
        }
    }
    public static function saveProductImage($image, $slug)
    {
        //$ext = $req->file('product_image')->extension();
        //$web_data['product_image'] = $req->file('product_image')->storeAs('product', $slug.".".$ext);
        $img = Image::make($image)->widen(640)->insert(storage_path().'/app/watermark.png', 'bottom-right', 0, 0)->crop(640,640)->encode('webp')->save(storage_path().'/app/product/'.$slug.'.webp', 85);
        $thumb = Image::make($image)->widen(100)->crop(100,100)->encode('webp')->save(storage_path().'/app/product/thumb-'.$slug.'.webp', 85);
        
        if(!empty($img)){
            return "product/$slug.webp";
        }else{
            return false;
        }
    }

    public static function saveServiceImage($image, $slug)
    {
        // $ext = $req->file('service_image')->extension();                  
        // $web_data['service_image'] = $req->file('service_image')->storeAs('service', $req->slug.".".$ext);
        $img = Image::make($image)->widen(640)->insert(storage_path().'/app/watermark.png', 'bottom-right', 0, 0)->crop(640,640)->encode('webp')->save(storage_path().'/app/service/'.$slug.'.webp', 85);
        $thumb = Image::make($image)->widen(100)->crop(100,100)->encode('webp')->save(storage_path().'/app/service/thumb-'.$slug.'.webp', 85);

        if(!empty($img)){
            return "service/$slug.webp";
        }else{
            return false;
        }
    }

    public static function saveBrandImage($image, $slug)
    {
        // $ext = $req->file('service_image')->extension();                  
        // $web_data['service_image'] = $req->file('service_image')->storeAs('service', $req->slug.".".$ext);
        $img = Image::make($image)->widen(150)->encode('webp')->save(storage_path().'/app/brand/'.$slug.'.webp', 85);

        if(!empty($img)){
            return "brand/$slug.webp";
        }else{
            return false;
        }
    }

    public static function savePageFeaturedImage($image, $slug)
    {
        $img = Image::make($image)->widen(1280)->encode('webp')->save(storage_path().'/app/pages/'.$slug.'.webp', 85);

        if(!empty($img)){
            return "pages/$slug.webp";
        }else{
            return false;
        }
    }

    public static function saveFile($document, $path, $name, $ext = '')
    {
        if(empty($ext)){
            $ext = $document->extension();    
        }
        return $document->storeAs($path, $name.".".$ext);
    }

    public static function uploadImage(Request $req)
    {   return $req->input();
        //$img = base64_decode($req->)
        return 'Working';
    }

    public static function googleDrive(Request $req)
    {  
        //Storage::disk('google')->put('Test.txt', 'Sample Data');
        //return Storage::disk('google')->allFiles();
        return Storage::disk('google')->allFiles();
    }


    public static function saveWarehouseImage($image, $name)
    {
        $img = Image::make($image)->encode('webp')->save(storage_path().'/app/warehouse/'.$name.'.webp', 85);   
        if(!empty($img)){
            return "warehouse/$name.webp";
        }else{
            return false;
        }
    }

}
