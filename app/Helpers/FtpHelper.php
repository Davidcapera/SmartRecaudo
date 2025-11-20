<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class FtpHelper
{
    /**
     * Subir archivo al servidor FTP
     */
    public static function subirArchivo(UploadedFile $archivo, string $carpeta): string
    {
        $nombreArchivo = time() . '_' . str_replace(' ', '_', $archivo->getClientOriginalName());
        $ruta = "$carpeta/$nombreArchivo";
        // crear la carpeta si no existe
        if (!Storage::disk('ftp')->exists($carpeta)) {
        Storage::disk('ftp')->makeDirectory($carpeta);
    }
        
        Storage::disk('ftp')->put($ruta, file_get_contents($archivo));
        
        return $ruta;
    }

    /**
     * Descargar archivo del servidor FTP
     */
    public static function descargarArchivo(string $ruta)
    {
        if (Storage::disk('ftp')->exists($ruta)) {
            return Storage::disk('ftp')->get($ruta);
        }
        
        return null;
    }

    /**
     * Eliminar archivo del servidor FTP
     */
    public static function eliminarArchivo(string $ruta): bool
    {
        if (Storage::disk('ftp')->exists($ruta)) {
            return Storage::disk('ftp')->delete($ruta);
        }
        
        return false;
    }

    /**
     * Verificar si un archivo existe
     */
    public static function existe(string $ruta): bool
    {
        return Storage::disk('ftp')->exists($ruta);
    }

    /**
     * Obtener URL de descarga
     */
    public static function obtenerUrl(string $ruta): string
    {
        return route('archivos.descargar', ['ruta' => base64_encode($ruta)]);
    }
}