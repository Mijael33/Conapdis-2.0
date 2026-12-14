<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Utilities;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    protected $_module = 'admin/settings';

    public function __construct()
    {
    $this->_module = 'admin/settings';
    $this->_title = 'Configuraciones';
    parent::__construct();
    }

    protected function ensureSuperAdmin(): void
    {
        if (!Utilities::userIsRole('super_admin')) {
            abort(403, 'Solo el Super Admin puede gestionar configuraciones.');
        }
    }

    public function index(Request $request)
    {
        $this->ensureSuperAdmin();

        $q = trim((string) $request->get('q', ''));
        $settings = Setting::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('setting_key', 'LIKE', "%{$q}%")
                      ->orWhere('setting_value', 'LIKE', "%{$q}%");
            })
            ->orderBy('setting_key')
            ->paginate(25)
            ->withQueryString();

        return view('admin.settings.index', compact('settings', 'q'));
    }

    public function create()
    {
        $this->ensureSuperAdmin();

        $setting = new Setting();
        return view('admin.settings.create', compact('setting'));
    }

    public function store(Request $request)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'setting_key' => [
                'required','string','max:190',
                Rule::unique('settings', 'setting_key')->whereNull('deleted_at')
            ],
            'setting_value' => 'nullable|string',
        ]);
 
        $data['setting_key'] = trim($data['setting_key']);

        Setting::create($data);

        return redirect()->route('admin.settings.index')->with('success', 'Configuración creada.');
    }

    public function edit(Setting $setting)
    {
        $this->ensureSuperAdmin();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request, Setting $setting)
    {
        $this->ensureSuperAdmin();

        $data = $request->validate([
            'setting_key' => [
                'required','string','max:190',
                Rule::unique('settings', 'setting_key')->ignore($setting->id)->whereNull('deleted_at')
            ],
            'setting_value' => 'nullable|string',
        ]);
        
        $data['setting_key'] = trim($data['setting_key']);

        $setting->update($data);

        return redirect()->route('admin.settings.index')->with('success', 'Configuración actualizada.');
    }

    public function destroy(Setting $setting)
    {
        $this->ensureSuperAdmin();

        $setting->delete();
        return redirect()->route('admin.settings.index')->with('success', 'Configuración eliminada.');
    }

    /**
     * Mostrar formulario de configuraciones de PDF
     */
    public function pdfConfig()
    {
        $this->ensureSuperAdmin();

        // Obtener configuraciones existentes
        $configs = [
            'direccion' => Setting::where('setting_key', 'pdf.direccion')->first()?->setting_value ?? '',
            'cintillo' => Setting::where('setting_key', 'pdf.cintillo')->first()?->setting_value ?? '',
            'firma' => Setting::where('setting_key', 'pdf.firma')->first()?->setting_value ?? '',
            'logo' => Setting::where('setting_key', 'pdf.logo')->first()?->setting_value ?? '',
            'pie_pagina' => Setting::where('setting_key', 'pdf.pie_pagina')->first()?->setting_value ?? '',
            'telefono' => Setting::where('setting_key', 'pdf.telefono')->first()?->setting_value ?? '',
            'email' => Setting::where('setting_key', 'pdf.email')->first()?->setting_value ?? '',
        ];

        return view('admin.settings.pdf-config', compact('configs'));
    }

    /**
     * Guardar configuraciones de PDF
     */
    public function pdfConfigUpdate(Request $request)
    {
        $this->ensureSuperAdmin();
        
        Log::info("pdfConfigUpdate iniciado", [
            'has_cintillo' => $request->hasFile('cintillo'),
            'has_firma' => $request->hasFile('firma'),
            'has_logo' => $request->hasFile('logo'),
        ]);

        // Validación básica para campos de texto
        $rules = [
            'direccion' => 'nullable|string|max:1000',
            'pie_pagina' => 'nullable|string|max:2000',
            'telefono' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
        ];
        
        // Solo validar archivos si realmente se están subiendo
        $imageFields = ['cintillo', 'firma', 'logo'];
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $rules[$field] = 'image|mimes:jpeg,png,jpg,gif,svg|max:2048';
            }
        }
        
        $data = $request->validate($rules);

        // Directorio para guardar imágenes
        $uploadPath = trim('uploads/settings');
        
        // Validar que el path no esté vacío
        if (empty($uploadPath)) {
            return redirect()->back()->with('error', 'Error: El directorio de carga no está configurado.');
        }

        // Guardar o actualizar cada configuración
        $settingsToUpdate = [
            'pdf.direccion' => $data['direccion'] ?? '',
            'pdf.pie_pagina' => $data['pie_pagina'] ?? '',
            'pdf.telefono' => $data['telefono'] ?? '',
            'pdf.email' => $data['email'] ?? '',
        ];

        foreach ($settingsToUpdate as $key => $value) {
            $setting = Setting::firstOrNew(['setting_key' => $key]);
            $setting->setting_value = $value;
            $setting->save();
        }

        // Asegurar que el directorio existe usando Storage
        try {
            $storage = Storage::disk('public');
            if (!$storage->exists($uploadPath)) {
                $result = $storage->makeDirectory($uploadPath, 0755, true);
                if (!$result) {
                    return redirect()->back()->with('error', 'No se pudo crear el directorio de carga.');
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al crear el directorio: ' . $e->getMessage());
        }

        // Manejar imágenes
        $imageFields = ['cintillo', 'firma', 'logo'];
        
        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                Log::info("Procesando archivo: {$field}");
                $file = $request->file($field);
                
                // Validar que el archivo sea válido
                if (!$file->isValid()) {
                    Log::warning("Archivo {$field} no es válido");
                    continue;
                }
                
                // Obtener extensión del archivo
                $extension = $file->getClientOriginalExtension();
                if (empty($extension)) {
                    // Si no hay extensión, intentar obtenerla del MIME type
                    $mimeType = $file->getMimeType();
                    if (strpos($mimeType, 'jpeg') !== false || strpos($mimeType, 'jpg') !== false) {
                        $extension = 'jpg';
                    } elseif (strpos($mimeType, 'png') !== false) {
                        $extension = 'png';
                    } elseif (strpos($mimeType, 'gif') !== false) {
                        $extension = 'gif';
                    } elseif (strpos($mimeType, 'svg') !== false) {
                        $extension = 'svg';
                    } else {
                        $extension = 'jpg'; // Por defecto jpg si no se puede determinar
                    }
                }
                
                // Eliminar imagen anterior si existe
                $oldSetting = Setting::where('setting_key', "pdf.{$field}")->first();
                if ($oldSetting && !empty($oldSetting->setting_value)) {
                    $oldFileName = trim($oldSetting->setting_value);
                    if (!empty($oldFileName)) {
                        $oldPath = $uploadPath . '/' . $oldFileName;
                        $storage = Storage::disk('public');
                        if ($storage->exists($oldPath)) {
                            try {
                                $storage->delete($oldPath);
                            } catch (\Exception $e) {
                                // Continuar aunque falle la eliminación del archivo anterior
                            }
                        }
                    }
                }

                // Generar nombre único para el archivo
                $fileName = 'pdf_' . $field . '_' . time() . '.' . $extension;
                $fileName = trim($fileName);
                
                // Validar que el nombre del archivo y el path no estén vacíos
                if (empty($fileName) || empty($uploadPath) || empty($extension)) {
                    Log::warning("Validación falló para {$field}: fileName={$fileName}, uploadPath={$uploadPath}, extension={$extension}");
                    continue;
                }
                
                Log::info("Intentando guardar archivo {$field}: {$fileName}");
                
                // Guardar archivo usando store() que es más simple y confiable
                try {
                    // Validar que el path y fileName no estén vacíos
                    if (empty($uploadPath) || empty($fileName)) {
                        Log::warning("uploadPath o fileName vacío para {$field}: uploadPath='{$uploadPath}', fileName='{$fileName}'");
                        continue;
                    }
                    
                    // Asegurar que uploadPath no tenga barras al final (usar variable local)
                    $cleanUploadPath = rtrim($uploadPath, '/\\');
                    $cleanFileName = trim($fileName);
                    
                    // Validar nuevamente después del trim
                    if (empty($cleanUploadPath) || empty($cleanFileName)) {
                        Log::warning("uploadPath o fileName vacío después de trim para {$field}");
                        continue;
                    }
                    
                    Log::info("Guardando archivo usando Storage::put: path={$cleanUploadPath}, fileName={$cleanFileName}");
                    
                    // Construir el path completo
                    $fullStoragePath = $cleanUploadPath . '/' . $cleanFileName;
                    
                    // Validar que el path completo no esté vacío
                    if (empty($fullStoragePath)) {
                        Log::error("fullStoragePath está vacío para {$field}");
                        continue;
                    }
                    
                    // Leer el contenido del archivo usando getContent() (método más confiable)
                    $fileContents = $file->getContent();
                    
                    if ($fileContents === false || empty($fileContents)) {
                        Log::error("No se pudo leer el contenido del archivo {$field}");
                        continue;
                    }
                    
                    // Usar Storage::put que es más directo
                    $storage = Storage::disk('public');
                    $result = $storage->put($fullStoragePath, $fileContents);
                    
                    if (!$result) {
                        Log::error("No se pudo guardar el archivo {$field} en storage usando put()");
                        return redirect()->back()->with('error', 'No se pudo guardar el archivo ' . $field . '.');
                    }
                    
                    Log::info("Archivo guardado exitosamente en: {$fullStoragePath}");
                    
                    Log::info("Archivo guardado exitosamente. Ahora guardando setting para pdf.{$field}");
                    
                    // Guardar ruta en setting solo si el archivo se guardó correctamente
                    // Usar updateOrCreate para asegurar que se guarde incluso si existe un registro eliminado
                    $settingKey = "pdf.{$field}";
                    
                    $setting = Setting::withTrashed()->where('setting_key', $settingKey)->first();
                    
                    if ($setting) {
                        Log::info("Setting existe para {$settingKey}, actualizando...");
                        // Si existe (incluso eliminado), restaurarlo y actualizarlo
                        if ($setting->trashed()) {
                            Log::info("Restaurando setting eliminado para {$settingKey}");
                            $setting->restore();
                        }
                        $setting->setting_value = $cleanFileName;
                        $saved = $setting->save();
                        Log::info("Setting actualizado: " . ($saved ? 'OK' : 'FALLÓ') . ", ID: " . $setting->id);
                    } else {
                        Log::info("Setting no existe, creando nuevo para {$settingKey}");
                        // Si no existe, crear uno nuevo
                        $setting = Setting::create([
                            'setting_key' => $settingKey,
                            'setting_value' => $cleanFileName
                        ]);
                        Log::info("Setting creado: ID=" . ($setting->id ?? 'NULL'));
                    }
                    
                    // Verificar que se guardó correctamente
                    if (!$setting || !$setting->id) {
                        Log::error("No se pudo guardar el setting para pdf.{$field}");
                        return redirect()->back()->with('error', 'No se pudo guardar la configuración para ' . $field . '.');
                    }
                    
                    Log::info("Setting guardado exitosamente para pdf.{$field} con valor: {$fileName}");
                } catch (\Exception $e) {
                    return redirect()->back()->with('error', 'Error al guardar el archivo ' . $field . ': ' . $e->getMessage());
                }
            }
        }

        return redirect()->route('admin.settings.pdf-config')->with('success', 'Configuraciones de PDF actualizadas correctamente.');
    }
}
