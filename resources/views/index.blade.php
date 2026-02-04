@extends('layout.header')
@section('content')
<div  class="container">
 
    
<div class="row ">
            <div class="col-md-12">
                <div class="title">
                    <h2>Post management System</h2>
                </div>
                <a class="btn btn-primary" href="{{route('posts.create')}} "><i class="fa fa-plus">Add New post</i> </a>
                    <div class="title-body">
                        <table class="table table-hover table-bordered" id="sampleTable">
                            <thead>
                            <tr>
                                <th>title</th>
                                <th>Description</th>
                                <th>Published_at</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach( $posts as $post)
                            <tr>
                                <td>{{ $post->title }} </td>
                                <td>{{ $post->description }} </td>
                                <td>{{ $post->published_at }} </td>
                                
                                 <td>
                                    <a class="btn btn-primary" href="{{route('posts.edit',$post->id)}}" ><i class="fa fa-edit" >edit</i></a>
                                    <form action ="{{route('posts.destroy', $post->id) }}"  method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                   
                                    <button class="btn btn-danger  waves-effect" type="submit" onclick="return confirm('Are u sure want to delete this post');">
                                        <i class="fa fa-trash">delete</i>
                                    </button>
                                     </form>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>
                        </table>
                    
                </div>
            </div>
        </div>
        {{ $posts->links() }}
    </main>

</div>
</div>
@endsection
