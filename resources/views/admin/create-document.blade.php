@extends('layouts.layout')

@section('title')
    Create Document
@endsection

@section('content')
    <div class="container bg-color">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="login-card">

                    <form action="{{route('admin.document.store')}}" method="post" autocomplete="off"
                          enctype="multipart/form-data">
                        @csrf
                        <h2>Create document</h2>
                        @if (session('error'))
                            <div class="alert alert-danger" id="error_status">
                                {{ session('error') }}
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="document_name">Name</label>
                            <input type="text" id="document_name" name="documentName" required>
                            @if($errors->any())
                                @if($errors->has('documentName'))
                                    <div class="error text-left">{{$errors->first('documentName')}}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="url">Add URL</label>
                            <input type="url" id="url" name="url">
                            @if($errors->any())
                                @if($errors->has('url'))
                                    <div class="error text-left">{{$errors->first('url')}}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="language">Add language</label>
                            <input type="text" id="language" name="language" required>
                            @if($errors->any())
                                @if($errors->has('language'))
                                    <div class="error text-left">{{$errors->first('language')}}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="team">For which team</label>
                            <input type="text" id="team" name="team" value="{{ old('team') }}" required>
                            @if($errors->any())
                                @if($errors->has('team'))
                                    <div class="error text-left">{{$errors->first('team')}}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Do you want to add this privately or publicly?</label>
                        </div>
                        <div class="radio-group">
                            <label>
                                <input type="radio" id="private" name="isPrivate" value="1" required>Private
                            </label>
                            <label>
                                <input type="radio" id="public" name="isPrivate" value="0">Public
                            </label>
                            @if($errors->any())
                                @if($errors->has('isPrivate'))
                                    <div class="error text-left">{{$errors->first('isPrivate')}}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            Upload file
                        </div>
                        <div>
                            <input type="file" id="file" name="document">
                            @if($errors->any())
                                @if($errors->has('document'))
                                    <div class="error text-left">{{$errors->first('document')}}</div>
                                @endif
                            @endif
                        </div>

                        <br>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" cols="67" rows="5" required></textarea>
                            @if($errors->any())
                                @if($errors->has('description'))
                                    <div class="error text-left">{{$errors->first('description')}}</div>
                                @endif
                            @endif
                        </div>

                        <button type="submit">Save</button>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        setTimeout(function () {
            $("#error_status").hide();
        }, 5000);
    </script>
@endsection
