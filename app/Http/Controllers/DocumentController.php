<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Smalot\PdfParser\Parser; // Importamos la librería de PDF

class DocumentController extends Controller
{
    // 1. Devolver la lista de documentos (sin el contenido pesado)
    public function index()
    {
        $documents = Document::select('id', 'title', 'original_filename', 'created_at')->get();
        return response()->json($documents);
    }

    // 2. Subir un archivo, extraer el texto y guardarlo
    public function store(Request $request)
    {
        // Validamos que envíen un archivo y el título
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:txt,pdf|max:10240', // Máximo 10MB
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $content = '';

        // Lógica de extracción dependiendo del tipo de archivo
        if ($extension === 'txt') {
            $content = file_get_contents($file->getRealPath());
        } elseif ($extension === 'pdf') {
            $parser = new Parser();
            $pdf = $parser->parseFile($file->getRealPath());
            $content = $pdf->getText();
        }

        // Limpiar un poco el texto (quitar espacios en blanco excesivos)
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim($content);

        // Guardar en la base de datos
        $document = Document::create([
            'user_id' => 1, // Por ahora forzamos un ID de usuario hasta que hagamos el login
            'title' => $request->title,
            'original_filename' => $file->getClientOriginalName(),
            'content' => $content,
        ]);

        return response()->json([
            'message' => 'Documento procesado y guardado con éxito',
            'document' => $document
        ], 201);
    }

    // 3. Devolver un documento específico con todo su texto
    public function show($id)
    {
        $document = Document::findOrFail($id);
        return response()->json($document);
    }

    // 4. Eliminar un documento
    public function destroy($id)
    {
        $document = Document::findOrFail($id);
        $document->delete();

        return response()->json(['message' => 'Documento eliminado correctamente']);
    }
}