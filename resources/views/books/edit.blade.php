@extends('layout')

@section('page-content')
<p><a href="{{ route('books.index') }}">Back</a></p>
    <legend>Edit Book</legend>
    <form method="post" action="{{ route('books.update') }}">
        @csrf
        <input type="hidden" name="id" value="{{ $book->id }}">

        <div class="form-group">
            <label for="title" class="col-sm-2 control-label">Title</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old('title', $book->title) }}" id="title" name="title" placeholder="Enter Title">
                <div>{{ $errors->first('title') }}</div>
            </div>
        </div>
        <div class="form-group">
            <label for="author" class="col-sm-2 control-label">Author</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old('author', $book->author) }}" id="author" name="author" placeholder="Author Name">
                <div>{{ $errors->first('author') }}</div>
            </div>
        </div>
        <div class="form-group">
            <label for="short_description" class="col-sm-2 control-label">Short Description</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old('short_description', $book->short_description) }}" id="short_description" name="short_description" placeholder="Write short description">
                <div>{{ $errors->first('short_description') }}</div>
            </div>
        </div>
        <div class="form-group">
            <label for="isbn" class="col-sm-2 control-label">ISBN</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old('isbn', $book->isbn) }}" id="isbn" name="isbn" placeholder="Enter ISBN">
                <div>{{ $errors->first('isbn') }}</div>
            </div>
        </div>
        <div class="form-group">
            <label for="stock" class="col-sm-2 control-label">Stock</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old('stock', $book->stock) }}" id="stock" name="stock" placeholder="Enter no of Stock">
                <div>{{ $errors->first('stock') }}</div>
            </div>
        </div>
        <div class="form-group">
            <label for="price" class="col-sm-2 control-label">Price</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old('price', $book->price) }}" id="price" name="price" placeholder="Enter price">
                <div>{{ $errors->first('price') }}</div>
            </div>
        </div>
        <div class="form-group">
            <label for="publication_year" class="col-sm-2 control-label">Publication Year</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" value="{{ old('publication_year', $book->publication_year) }}" id="publication_year" name="publication_year" placeholder="Enter publication_year">
                <div>{{ $errors->first('publication_year') }}</div>
            </div>
        </div>


        <div class="form-group">
            <div class="col-sm-offset-2 col-sm-10">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </form>

@endsection



