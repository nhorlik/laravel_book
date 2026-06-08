<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Author;
use App\Models\Publisher;
use App\Models\Category;


class BookController extends Controller
{
    public function index()
    {
        // 1. Könyvek lekérése a JOIN-okkal (ez már megvolt)
        $books = DB::connection('mysql')
            ->table('books')
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->join('publishers', 'books.publisher_id', '=', 'publishers.id')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->select(
                'books.*', 
                'authors.name as author_name', 
                'publishers.name as publisher_name', 
                'categories.name as category_name'
            )
            ->get();

        // 2. ÚJ: Lekérjük a segédtáblákat a legördülő menükhöz
        $authors = Author::all();
        $publishers = Publisher::all();
        $categories = Category::all();

        // ÁTÍRVA: Most már az új books/index.blade.php fájlt nyitja meg
        return view('books.index', compact('books', 'authors', 'publishers', 'categories'));
    }

    public function store(Request $request)
    {
        // Elmentjük az adatokat a MySQL adatbázisba
        DB::connection('mysql')->table('books')->insert([
            'title'        => $request->input('title'),
            'isbn'         => $request->input('isbn'),
            'price'        => $request->input('price'),
            'description'  => $request->input('description'),
            'cover_url'    => '', // Egyelőre üresen hagyjuk
            'author_id'    => $request->input('author_id'),
            'publisher_id' => $request->input('publisher_id'),
            'category_id'  => $request->input('category_id'),
        ]);

        // Miután elmentette, visszairányítjuk a felhasználót a könyvek oldalra
        return redirect('/konyvek')->with('success', 'Könyv sikeresen hozzáadva!');
    }

    public function edit($id)
    {
        $book = DB::connection('mysql')->table('books')->where('id', $id)->first();

        if (! $book) {
            abort(404);
        }

        $books = DB::connection('mysql')
            ->table('books')
            ->join('authors', 'books.author_id', '=', 'authors.id')
            ->join('publishers', 'books.publisher_id', '=', 'publishers.id')
            ->join('categories', 'books.category_id', '=', 'categories.id')
            ->select(
                'books.*', 
                'authors.name as author_name', 
                'publishers.name as publisher_name', 
                'categories.name as category_name'
            )
            ->get();

        $authors = DB::connection('mysql')->table('authors')->get();
        $publishers = DB::connection('mysql')->table('publishers')->get();
        $categories = DB::connection('mysql')->table('categories')->get();

        // ÁTÍRVA: Szerkesztéskor is az új books/index.blade.php fájlt használjuk
        return view('books.index', compact('books', 'authors', 'publishers', 'categories', 'book'));
    }

    public function update(Request $request, $id)
    {
        DB::connection('mysql')->table('books')->where('id', $id)->update([
            'title'        => $request->input('title'),
            'isbn'         => $request->input('isbn'),
            'price'        => $request->input('price'),
            'description'  => $request->input('description'),
            'author_id'    => $request->input('author_id'),
            'publisher_id' => $request->input('publisher_id'),
            'category_id'  => $request->input('category_id'),
        ]);

        return redirect('/konyvek')->with('success', 'Könyv sikeresen frissítve!');
    }

    public function destroy($id)
    {
        DB::connection('mysql')->table('books')->where('id', $id)->delete();

        return redirect('/konyvek')->with('success', 'Könyv sikeresen törölve!');
    }

    public function storeAuthor(Request $request)
    {
        // Új szerző beszúrása az authors táblába
        DB::connection('mysql')->table('authors')->insert([
            'name' => $request->input('name'),
            'bio'  => $request->input('bio'), // Opcionális leírás a szerzőről
        ]);

        return redirect('/konyvek')->with('success', 'Új szerző sikeresen hozzáadva!');
    }

    public function storePublisher(Request $request)
    {
        // Új kiadó beszúrása a publishers táblába
        DB::connection('mysql')->table('publishers')->insert([
            'name' => $request->input('name'),
        ]);

        return redirect('/konyvek')->with('success', 'Új kiadó sikeresen hozzáadva!');
    }
    
    public function storeCategory(Request $request)
    {
        // Új kategória beszúrása a categories táblába
        DB::connection('mysql')->table('categories')->insert([
            'name' => $request->input('name'),
        ]);

        return redirect('/konyvek')->with('success', 'Új kategória sikeresen hozzáadva!');
    }
}