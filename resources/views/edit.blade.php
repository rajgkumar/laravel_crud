@extends('layout.header')
@section('content')
<div  class="container">
<form action="{{ route('posts.update', $post->id) }}" method='post'>
    @csrf
    @method('PUT')
    
  <div class="mb-3 mt-5">
    <label for="title" class="form-label">Title</label>
    <input type="text" class="form-control" id="title" value="{{$post->title}}" placeholder="Enter Your Title" name="title" class="@error('title') is-invalid @enderror" / >
  </div>
  @error('title')
  <div class="alert alert-danger">
        {{ $message }}
    </div>
  @enderror
  <label for="comment">Description:</label>
<textarea class="form-control" rows="5" id="comment" name="description"  class="@error('description') is-invalid @enderror" >{{$post->description}}</textarea>
@error('description')
  <div class="alert alert-danger">
        {{ $message }}
    </div>
  @enderror
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>
@endsection
