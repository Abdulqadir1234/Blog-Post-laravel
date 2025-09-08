@extends('frontend.layout.master')

@section('content')
    
        <!-- Page Header-->
        <header class="masthead" style="background-image: url('{{asset('frontend/assets/img/home-bg.jpg')}}')">
            <div class="container position-relative px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <div class="site-heading">
                            <h1 class="text-warning">Blog Post</h1>
                            <span class="subheading text-white">You Can Find Our Latest And New News</span>
                            <span>All Posts : {{$numbers}}</span>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Main Content-->
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <!-- Post preview-->

                    @foreach ($posts as $item)
                        
                    <div class="post-preview">
                        <a href="{{route('home.show',['slug'=>$item->slug])}}">
                            <h2 class="post-title">{{$item->tittle}}</h2>
                            <h3 class="post-subtitle">{{$item->sub_tittle}}</h3>
                        </a>
                        <p class="post-meta">
                            {{$item->created_at->diffForHumans()}}
                        </p>
                    </div>
                    @endforeach
                    
                   {{$posts->links()}}
                   
                    <hr class="my-4" />
                   
                </div>
            </div>
        </div>

@endsection

      