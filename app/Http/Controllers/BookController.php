<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Book;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $books = Book::with('category')->latest()->get();
        return response()->json($books);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'edicion' => 'required|string|max:255',
            'fecha_lanzamiento' => 'required|date',
            'categoria_id' => 'required|exists:categories,id',
            'imagen_portada' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('imagen_portada');

        if ($request->hasFile('imagen_portada')) {
            $file = $request->file('imagen_portada');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('covers', $filename, 'public');
            $data['imagen_portada'] = '/storage/' . $path;
        }

        $book = Book::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Libro creado exitosamente.',
            'data' => $book->load('category')
        ], 201);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
            'editorial' => 'required|string|max:255',
            'edicion' => 'required|string|max:255',
            'fecha_lanzamiento' => 'required|date',
            'categoria_id' => 'required|exists:categories,id',
            'imagen_portada' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->except('imagen_portada');

        if ($request->hasFile('imagen_portada')) {
            // Delete old image if exists
            if ($book->imagen_portada) {
                $oldPath = str_replace('/storage/', '', $book->imagen_portada);
                if (\Storage::disk('public')->exists($oldPath)) {
                    \Storage::disk('public')->delete($oldPath);
                }
            }

            $file = $request->file('imagen_portada');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('covers', $filename, 'public');
            $data['imagen_portada'] = '/storage/' . $path;
        }

        $book->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Libro actualizado exitosamente.',
            'data' => $book->load('category')
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        if ($book->imagen_portada) {
            $oldPath = str_replace('/storage/', '', $book->imagen_portada);
            if (\Storage::disk('public')->exists($oldPath)) {
                \Storage::disk('public')->delete($oldPath);
            }
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Libro eliminado exitosamente.'
        ], 200);
    }
}
