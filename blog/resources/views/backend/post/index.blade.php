@extends('backend.layout.master')

@section('content')
      <!-- Begin Page Content -->
      <div class="container-fluid">

     <div class="card">
        @if(Session::has('success'))
        <div class="alert alert-success" role="alert">
         {{Session::get('success')}}
        </div>

        @endif
        <div class="card-header">
            Posts
         <a href="{{route('post.create')}}" class="btn btn-success float-right">Create Post</a>
        
         <a href="{{route('post.trash')}}" class="btn btn-danger mx-2 float-right">Trash</a>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>

                    <th>No</th>
                    <th>Tittle</th>
                    <th>Sub Tittle</th>
                    <th>Option</th>
                </tr>

                    
                </thead>
                <tbody>
                    @foreach ($posts as $index=>$item)
                    <tr>

                    <td>{{($posts->currentPage()*5)-5 + $index+1}}</td>
                    <td>{{$item->tittle}}</td>
                    <td>{{$item->sub_tittle}}</td>
                    <td>
                        <a href="{{route('delete',['id'=>$item->id])}}"><i class="fa fa-trash"></i></a>|
                        <a href="{{route('post.edit',['post'=>$item->id])}}"><i class="fa fa-edit"></i></a>

                    </td>
                </tr>

                    @endforeach
                </tbody>
              
            </table>
            <tfoot>
                {{$posts->links()}}
            </tfoot>

        </div>
     </div>


@endsection
             