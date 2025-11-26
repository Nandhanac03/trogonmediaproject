@extends('layouts.headerfooter')

    <div class="blog_detail_page">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <h1 class="blog_name">{{$blog->name}}
                    </h1>
                    <div class="clearfix">
                        <img src="{{ asset('uploads/blog/' . $blog->image) }}" class="col-md-6 col-12 float-md-start mb-3 me-md-3"
                            alt="...">

                        {!!$blog->descr!!}
                    </div>
                </div>
            </div>
        </div>
    </div>

