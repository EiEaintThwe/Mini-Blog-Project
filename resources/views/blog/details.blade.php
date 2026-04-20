@extends('layouts.master')

@section('title', 'Mini Blogs Project')

@section('content')

    <div class="container">
        <div class="row">
            <div class="col-6 offset-3">
                <a href="{{ route('blog.list') }}" class="btn bg-dark text-white m-1 p-2 rounded shadow-sm">Back</a>
                <div class="card">
                    <div class="card-body">
                        {{-- <form action="{{ route('blog.details', $blog->id) }}" method="GET">
                            @csrf --}}

                            <div class="my-2 text-center">
                                <img src="{{ asset('blogImages/' . $blog->image) }}" style="width: 180px" alt="">
                            </div>
                            <div class="my-2">
                                <input type="text" name="title" value="{{ $blog->title }}"
                                    class="form-control w-100 @error('title') is-invalid @enderror"
                                    disabled>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="my-2">
                                <textarea name="description" id="" cols="30" rows="10"
                                    class="form-control w-100 @error('description')
                                is-invalid
                                @enderror"
                                    disabled>{{ $blog->description }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="my-2">
                                <input type="text" name="ownerName" value="{{ $blog->owner_name }}"
                                    class="form-control w-100 @error('ownerName') is-invalid
                                @enderror"
                                    disabled>
                                @error('ownerName')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        {{-- </form> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
