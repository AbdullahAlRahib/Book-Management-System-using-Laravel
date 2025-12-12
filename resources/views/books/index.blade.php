@extends('layout') @section('page-content')

<h1></h1>
<h1></h1>
<div class="row">
        <div class="col-lg-10">
            <form method="get" action="{{ route('books.index')}}">
                <div class="form-row">
                    <div class="col-8">
                        <input type="text" class="form-control" id="search by book title or author name" name="search" placeholder="search" value="{{request('search')}}">
                    </div>
                    <div class="col">
                        <button type="submit" class="btn btn-default">Search</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-lg-2">
            <div class="d-flex justify-content-end mb-3">
                <a class="btn btn-primary" href="{{ route('books.create') }}">New Book</a>
            </div>
        </div>
</div>

<h1></h1>
<h1></h1>
<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Title</th>
            <th scope="col">Author</th>
            <th scope="col">Description</th>
            <th scope="col" >Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>{{$book->id}}</td>
            <td>{{$book->title}}</td>
            <td>{{$book->author}}</td>
            <td>{{$book->short_description}}</td>
            <td>
                    <form method="post" action="{{route('books.destroy',$book->id)}}" onsubmit="return confirm('Are you sure to delete?')">
                        @csrf
                        @method('DELETE')
                        <input  class="btn btn-danger" type="submit" value="Delete">
                    </form>
                    <a href="{{route('books.edit',$book->id)}}" class="btn btn-success">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{$books->links()}}

@endsection
