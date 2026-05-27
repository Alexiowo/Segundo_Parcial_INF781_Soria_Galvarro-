<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Models\Product;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            // VER PRODUCTOS
            new Middleware(
                'permission:ver productos',
                only: ['index', 'show']
            ),

            // CREAR PRODUCTOS
            new Middleware(
                'permission:crear productos',
                only: ['store']
            ),

            // EDITAR PRODUCTOS
            new Middleware(
                'permission:editar productos',
                only: ['update']
            ),

            // ELIMINAR PRODUCTOS
            new Middleware(
                'permission:eliminar productos',
                only: ['destroy']
            ),

            // APROBAR MOVIMIENTO
            new Middleware(
                'role_or_permission:admin|aprobar movimiento',
                only: ['edit']
            ),

        ];
    }

    // LISTAR
    public function index()
    {
        $products = Product::all();

        return view(
            'products.index',
            compact('products')
        );
    }

    // FORMULARIO CREAR
    public function create()
    {
        return view('products.create');
    }

    // GUARDAR
    public function store(Request $request)
    {

        Product::create([

            'name' => $request->name,

            'description' => $request->description,

            'price' => $request->price,

            'stock' => $request->stock,

            'warehouse_id' => 1

        ]);

        return redirect()->route(
            'products.index'
        );
    }

    // MOSTRAR
    public function show(Product $product)
    {
        return view(
            'products.show',
            compact('product')
        );
    }

    // FORM EDITAR
    public function edit(Product $product)
    {
        return view(
            'products.edit',
            compact('product')
        );
    }

    // ACTUALIZAR
    public function update(
        Request $request,
        Product $product
    ) {

        $product->update([

            'name' => $request->name,

            'description' => $request->description,

            'price' => $request->price,

            'stock' => $request->stock,

        ]);

        return redirect()->route(
            'products.index'
        );
    }

    // ELIMINAR
    public function destroy(Product $product)
    {

        $product->delete();

        return redirect()->route(
            'products.index'
        );
    }
    public function approve(Product $product)
    {

        $this->authorize(
            'approve',
            $product
        );

        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Movimiento aprobado'
            );
    }
    public function registerMovement(Product $product)
    {
        return redirect()
            ->route('products.index')
            ->with(
                'success',
                'Movimiento registrado'
            );
    }
}