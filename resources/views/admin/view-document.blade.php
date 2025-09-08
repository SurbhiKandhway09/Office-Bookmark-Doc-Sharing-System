@extends('layouts.layout')

@section('title')
    View Document
@endsection

@section('content')
    <div class="container bg-color">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="login-card">

                    <h2>View Document</h2>

                    <div class="form-group">
                        <label for="document_name" class="view-doc">Name: </label>
                        <p id="document_name">{{ $document->document_name }}</p>
                    </div>

                    <div class="form-group">
                        <label for="url" class="view-doc">URL: </label>
                        <p id="url"> 
                        @if ($document->url)
                            <a href="{{ $document->url }}" target="_blank" class="doc">{{ $document->url }}</a>
                        @else
                            N/A
                        @endif</p>
                    </div>

                    <div class="form-group">
                        <label for="language" class="view-doc">Language: </label>
                        <p id="language">{{ $document->language }}</p>
                    </div>

                    <div class="form-group">
                        <label for="team" class="view-doc">Team: </label>
                        <p id="team">{{ $document->team }}</p>
                    </div>

                    <div class="form-group">
                        <label for="privacy" class="view-doc">Privacy: </label>
                        <p id="privacy">{{ $document->isPrivate ? 'Private' : 'Public' }}</p>
                    </div>

                    <div class="form-group">
                        <label for="file" class="view-doc">Uploaded File: </label>
                        <p id="file">
                        @if ($document->document)
                            <a href="{{ url('documents/' . $document->document) }}" class="doc" download>Download</a>
                        @else
                            N/A
                        @endif</p>
                    </div>

                    <div class="form-group">
                        <label for="description" class="view-doc">Description: </label>
                        <p id="description">{{ $document->description }}</p>
                    </div>
                    <a class="link-btn btn btn-primary" href="{{route('admin.document.edit', ['documentId' => $document->id])}}">Edit</a>
                </div>
            </div>
        </div>
    </div>
@endsection

