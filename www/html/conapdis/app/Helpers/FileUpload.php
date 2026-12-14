<?php // Code within app\Helpers\Helper.php
namespace App\Helpers;
use Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image as Image;

class FileUpload
{
    public static function create($files,$folder = ''){
        
        $imgs= array();
        $default_folder = '/uploads/';
        $path = public_path() . $default_folder . $folder ;
        if(isset($files)){
            foreach($files as $file){
                $fileName = $file->getClientOriginalName();
                $file->move($path, $fileName);
    
                $path_img = $default_folder . $folder . '/' . $fileName;
    
                array_push($imgs,$path_img);
            }
            if(count($imgs) === 1) {
                return $imgs[0];
            }
        }
        return $imgs;
    }
    public static function store($file, $folder = '')
    {   
        if (isset($file)) {
            $image = base64_encode(file_get_contents($file));
            $image_parts = explode(";base64,", $file);
            $image_type_aux = explode("image/", $image_parts[0]);
            $ext = $image_type_aux[1];
            /* $ext = $image->extension(); */
            $name = time() . "" . rand(10, 99) . "_1." . $ext;
            $data = $image_parts;
            $default_folder = '/storage/uploads/';
            $path = public_path(). $default_folder . $folder . '/' .$name;
            $full_path = public_path(). $default_folder . $folder;
            if (!File::exists($full_path)) {
                File::makeDirectory($full_path, 0755, true, true);
            }
            
            Image::make(file_get_contents($file))->save($path);
            
            $key = md5(base64_encode($file));
            $url = $folder == '' ? $name : $folder.'/'.$name;
            $data = [
                'url' => $url,
                'ext' => $ext,
                'mime' => $image_type_aux,
                'key' => $key
            ];
    
    
            return $data;
        }
    }

    public static function base64ToImage($file) 
    {
        $folderPath = 'storage/uploads/';
        $path = storage_path('/uploads');

        
        $image_parts = explode(";base64,", $file);

        $array1 = explode(';', $file);
        $array2 = explode('/', $array1[0]);

        $image_type = $array2[1];
        $image_base64 = base64_decode($image_parts[1]);

        $fileName = uniqid() . '.'.$image_type;
        $file = $folderPath . $fileName;

        

        Storage::disk('public')->put('uploads/' . $fileName, $image_base64);
        

        return $fileName;
    }

    public static function storeMedia($request)
    {
        $path = storage_path('app/public/uploads');

        try {
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        } catch (\Exception $e) {
            dd("catch error");
        }

        $file = $request;
        $trim = trim($file->getClientOriginalName());
        
        $name = uniqid() . '_' . str_replace(' ', '', $trim);

        $file->move($path, $name);

       return   $name;
    }

    public static function storeFichaPatient($pdf, $obj)
    {
        $path = storage_path('app/public/fichas_patients');

        try {
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        } catch (\Exception $e) {
            dd("catch error");
        }
        
        $file_name = self::formatFullName($obj->full_name);
        
        $url = $path.'/'.$file_name.'.pdf';

        $pdf->save($url);
 

       return  Storage::url($url);
    }

     public static function  formatFullName($full_name) {
    
        $formatted_name = str_replace(' ', '_', $full_name);
        $formatted_name = strtolower($formatted_name);
        $formatted_name = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $formatted_name);
        $formatted_name = preg_replace('/[^a-zA-Z0-9_]/', '', $formatted_name);
        
        return $formatted_name;
    }

    public static function deleteSignature($path)
    {
        try {
            $fullPath = public_path('storage/uploads/' . $path);

            if (is_string($path) && File::exists($fullPath)) {
                File::delete($fullPath);
                
                Log::info('Archivo de firma eliminado: ' . $fullPath);
            } else {
                // Manejar el caso en el que el path no es una cadena o el archivo no existe
                Log::warning('Error al eliminar el archivo de firma: ' . $path);
            }
        } catch (\Exception $e) {
            Log::error('Error al eliminar el archivo de firma: ' . $e->getMessage());
        }
    }

    public static function storeImage($request, $path, $name)
    {
        $path = storage_path($path);

        try {
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        } catch (\Exception $e) {
            dd("catch error");
        }
        
        $nombreOriginal = $request->file($name)->getClientOriginalName();
        $request->file($name)->move($path, $nombreOriginal);
         
    }

    public static function storeImageInterprete($request, $path, $name)
    {
        $path = storage_path('app/' . $path); // Corrección en la ruta

        try {
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }

            $nombreOriginal = $request->file($name)->getClientOriginalName();
            $request->file($name)->move($path, $nombreOriginal);

        } catch (\Exception $e) {
            Log::error('Error al guardar la imagen: ' . $e->getMessage()); // Registro del error
            throw $e; // Lanzar la excepción para que el controlador la maneje
        }
    }

}