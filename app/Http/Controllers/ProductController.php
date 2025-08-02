<?php

namespace App\Http\Controllers;

use App\Models\Product; // Importamos el modelo Product
use Illuminate\Http\Request; // Para manejar las peticiones HTTP

class ProductController extends Controller
{
    /**
     * Muestra una lista de productos. (READ - parte de R)
     */
    public function index()
    {
        $products = Product::all(); // Obtiene todos los productos de la base de datos
        return view('products.index', compact('products')); // Envía los productos a la vista 'products.index'
    }

    /**
     * Muestra el formulario para crear un nuevo producto. (CREATE - parte de C)
     */
    public function create()
    {
        return view('products.create'); // Muestra el formulario 'products.create'
    }

    /**
     * Guarda un producto recién creado en la base de datos. (CREATE - parte de C)
     */
    public function store(Request $request)
    {
        // Validación de datos: ¡SUPER IMPORTANTE!
        $request->validate([
            'name' => 'required|string|max:255', // Nombre es obligatorio, texto, máximo 255 caracteres
            'description' => 'nullable|string', // Descripción es opcional, texto
            'price' => 'required|numeric|min:0', // Precio es obligatorio, numérico, mínimo 0
        ]);

        Product::create($request->all()); // Crea el producto con los datos validados
        return redirect()->route('products.index')->with('success', 'Producto creado exitosamente.'); // Redirige a la lista con un mensaje
    }

    /**
     * Muestra los detalles de un producto específico. (READ - parte de R)
     */
    public function show(Product $product) // Inyección de dependencia: Laravel encuentra el producto por su ID
    {
        return view('products.show', compact('product')); // Muestra la vista de detalles
    }

    /**
     * Muestra el formulario para editar un producto específico. (UPDATE - parte de U)
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product')); // Muestra el formulario de edición
    }

    /**
     * Actualiza un producto específico en la base de datos. (UPDATE - parte de U)
     */
    public function update(Request $request, Product $product)
    {
        // Validación de datos (similar al store)
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update($request->all()); // Actualiza el producto con los datos validados
        return redirect()->route('products.index')->with('success', 'Producto actualizado exitosamente.'); // Redirige con mensaje
    }

    /**
     * Elimina un producto específico de la base de datos. (DELETE - parte de D)
     */
    public function destroy(Product $product)
    {
        $product->delete(); // Elimina el producto
        return redirect()->route('products.index')->with('success', 'Producto eliminado exitosamente.'); // Redirige con mensaje
    }
}
