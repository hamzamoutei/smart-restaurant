@extends('layouts.app')

@section("content")

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <a href="/home" class="btn btn-outline-secondary">
                                    <i class="fa fa-chevron-left"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                             @include('layouts.sidebar')
                        </div>
                        <div class="col-md-8">
                                <h3 class="text-secondary border-bottom mb-3 p-2">
                                    <i class="fas fa-plus">

                                    </i>Modifier la categorie {{ $category->title}}
                                </h3>
                            
                            <form action="{{ route("categories.update",$category->slug) }}" method="post">
                                @csrf
                                @method("PUT")
                                <div class="form-group">
                                    <input type="text" name="title" id="title"
                                    class="form-control"
                                    placeholder="Title"
                                    value="{{$category->title}}"
                                    >
                                </div><br>
                                <div class="form-group">
                                    <button class="btn btn-primary">
                                        Valider
                                    </button>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection