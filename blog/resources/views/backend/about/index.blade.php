@extends('backend.layout.master')

@section('content')
      <!-- Begin Page Content -->
      <div class="container-fluid">

     <div class="card">
        <div class="card-header">
            About
        </div>
        <div class="card-body">
          <form class="form-group" method="post" action="{{route('about.store')}}" enctype="multipart/form-data">
            @csrf
            <label class="text-primary"  for="tittle">Tittle : </label>
            <input class="form-control" type="text" name="tittle" value="{{$abouts->tittle}}" placeholder="enter about tittle">
            @error('tittle')
                <p class="text-danger">{{$message}}</p>
            @enderror
            <label class="text-primary" for="sub_tittle">Sub Tittle : </label>
            <input class="form-control" type="text" name="sub_tittle" value="{{$abouts->sub_tittle}}" placeholder="enter about Sub tittle">
            @error('sub_tittle')
            <p class="text-danger">{{$message}}</p>
           @enderror
            <label class="text-primary" for="description">Description :</label>
            <textarea class="form-control" name="description"   cols="30" rows="8" placeholder="Enter the about Description">{{$abouts->description}}</textarea>
            @error('description')
            <p class="text-danger">{{$message}}</p>
            @enderror
            <button type="submit" class="btn btn-success mt-2">save</button>
          </form>
        </div>
     </div>


@endsection
             