@extends('layouts.layout')

@section('title')
    Edit Document
@endsection

@section('content')
    <div class="container bg-color">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="login-card">
                    <form action="{{ route('admin.document.update') }}" method="post" autocomplete="off"
                          enctype="multipart/form-data">
                        @csrf
                        <h2>Edit Document</h2>
                        @if (session('error'))
                            <div class="alert alert-danger" id="error_status">
                                {{ session('error') }}
                            </div>
                        @endif
                        <input type="hidden" name="documentId" value="{{$document->id}}">
                        <div class="form-group">
                            <label for="document_name">Name</label>
                            <input type="text" id="document_name" name="documentName"
                                   value="{{$document->document_name}}" required>
                            @if($errors->any())
                                @if ($errors->has('documentName'))
                                    <div class="error">{{ $errors->first('documentName') }}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="url">Add URL</label>
                            <input type="url" id="url" name="url" value="{{$document->url}}">
                            @if($errors->any())
                                @if ($errors->has('url'))
                                    <div class="error">{{ $errors->first('url') }}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="language">Add Language</label>
                            <input type="text" id="language" name="language" value="{{ $document->language }}" required>
                            @if($errors->any())
                                @if ($errors->has('language'))
                                    <div class="error">{{ $errors->first('language') }}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="team">For which team</label>
                            <input type="text" id="team" name="team" value="{{$document->team}}" required>
                            @if($errors->any())
                                @if ($errors->has('team'))
                                    <div class="error">{{ $errors->first('team') }}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Do you want to add this privately or publicly?</label>
                        </div>

                        <div class="radio-group">
                            <label>
                                <input type="radio" id="private" name="isPrivate" value="1"
                                       @if($document->is_private == 1) checked @endif required> Private
                            </label>
                            <label>
                                <input type="radio" id="public" name="isPrivate" value="0"
                                       @if($document->is_private == 0) checked @endif> Public
                            </label>
                            @if($errors->any())
                                @if ($errors->has('isPrivate'))
                                    <div class="error">{{ $errors->first('isPrivate') }}</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="file">Upload file</label>
                            <input type="file" id="file" name="document">
                            @if($errors->any())
                                @if ($errors->has('document'))
                                    <div class="error">{{ $errors->first('document') }}</div>
                                @endif
                            @endif
                            @if($document->document)
                                <a href="{{ url('documents/' . $document->document) }}" class="doc"
                                   download>Download</a>
                            @else
                                Not yet uploaded
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" class="form-control"
                                      rows="5" required>{{ $document->description }}</textarea>
                            @if($errors->any())
                                @if ($errors->has('description'))
                                    <div class="error">{{ $errors->first('description') }}</div>
                                @endif
                            @endif
                        </div>

                        <button class="btn" type="submit">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
