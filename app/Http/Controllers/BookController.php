<?php

namespace App\Http\Controllers;
use App\Models\book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    //
     public function index(Request $request)
    {
        if($request->has(key:'search')){
            $books=book::where('title', 'like','%'.$request->search.'%')
                ->orWhere('author', 'like','%'.$request->search.'%')
                ->paginate(10);
        }else{
            $books = book::paginate(10);
        }
        
        return view(view:'books.index')->with('books',$books);
    }


    public function create()
    {
        return view(view:'books.create');
    }

    public function store(Request $request)
    {
        $rules=[
            'title' =>'required',
            'author' =>'required',
            'short_description' =>'required',
            'isbn' =>'required|size:13',
            'stock' =>'required|numeric|integer|gte:0',
            'price' =>'required|numeric|gt:0',
            'publication_year' =>'required|numeric|integer',
        ];

        $messages=[
            'stock.gte' =>'The stock must be greater than or equal to 0',
            'price.gt' =>'The stock must be greater than 0',
        ];
        $request->validate($rules,$messages);

        $book = book::create($request->all());
        return redirect()->route(route:'books.index');
    }

    public function destroy(Request $request,$id)
    {
        $book = book::find($id);
        $book->delete();
        return redirect()->route(route:'books.index');
    }

    public function edit(Request $request, $id)
    {
        $book = Book::find($id);
        return view('books.edit')->with('book', $book);
    }


    public function update(Request $request)
    {
        $rules = [
            'title' =>'required',
            'author' =>'required',
            'short_description' =>'required',
            'isbn' =>'required|size:13',
            'stock' =>'required|numeric|integer|gte:0',
            'price' =>'required|numeric|gt:0',
            'publication_year' =>'required|numeric|integer',
        ];

        $messages = [
            'stock.gte' =>'The stock must be greater than or equal to 0',
            'price.gt' =>'The stock must be greater than 0',
        ];

        $request->validate($rules, $messages);

        $book = book::find($request->id);
        $book->title = $request->title;
        $book->author = $request->author;
        $book->short_description = $request->short_description;
        $book->isbn = $request->isbn;
        $book->stock = $request->stock;
        $book->price = $request->price;
        $book->publication_year = $request->publication_year;
        $book->save();

        return redirect()->route('books.index');
    }



}
