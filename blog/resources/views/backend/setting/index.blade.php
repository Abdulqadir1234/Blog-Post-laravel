@extends('backend.layout.master')

@section('content')
      <!-- Begin Page Content -->
      <div class="container-fluid">

     <div class="card">
        <div class="card-header">
            Website Setting
        </div>
        <div class="card-body">
          <form class="form-group" method="post" action="{{route('setting.store')}}" enctype="multipart/form-data">
            @csrf

            <label class="text-primary"  for="logo">Logo : </label>
            <input  value="{{$setting->logo}}" type="file" name="logo">
            @error('logo')
                <p class="text-danger">{{$message}}</p>
            @enderror
           <br>
            <label class="text-primary" for="facebook">Facebook : </label>
            <input class="form-control" value="{{$setting->facebook}}" type="text" name="facebook" placeholder="enter website facebook">
            @error('facebook')
            <p class="text-danger">{{$message}}</p>
           @enderror

           <label class="text-primary" for="twitter">twitter : </label>
            <input class="form-control" type="text" value="{{$setting->twitter}}" name="twitter" placeholder="enter website twitter">
            @error('twitter')
            <p class="text-danger">{{$message}}</p>
           @enderror

           <label class="text-primary" for="email">email : </label>
            <input class="form-control" type="text" value="{{$setting->email}}" name="email" placeholder="enter your email">
            @error('email')
            <p class="text-danger">{{$message}}</p>
           @enderror

           <label class="text-primary" for="phone">phone : </label>
            <input class="form-control" type="text" value="{{$setting->phone}}" name="phone" placeholder="enter your phone number">
            @error('phone')
            <p class="text-danger">{{$message}}</p>
           @enderror

           <label class="text-primary" for="adress">Adress : </label>
            <input class="form-control" type="text" value="{{$setting->adress}}" name="adress" placeholder="enter your adress">
            @error('adress')
            <p class="text-danger">{{$message}}</p>
           @enderror

            
            <button type="submit" class="btn btn-success mt-2">save</button>
          </form>
        </div>
     </div>


@endsection
             