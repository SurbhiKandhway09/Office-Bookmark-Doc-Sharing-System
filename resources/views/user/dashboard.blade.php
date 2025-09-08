@extends('layouts.layout')

@section('title')
    Dashboard
@endsection

@section('content')
    <div class="container bg-color">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="login-card dashboard">
                    <h2>Hello {{Auth::user()->name}} !!</h2>
                    <!-- Nav tabs -->
                    <div class="d-flex justify-content-end mt-2">
                        <a href="{{ route('document.create') }}" class="add-document btn btn-primary doc">
                            <i class="fas fa-plus"></i> Add document
                        </a>
                    </div>
                    <ul class="nav nav-tabs">
                        <li class="active">
                            <a href="#1" data-toggle="tab" class="doc">Private Documents</a>
                        </li>
                        <li><a href="#2" data-toggle="tab" class="doc">Public Documents</a>
                        </li>
                    </ul>

                    <!-- Tab content -->
                    <div class="tab-content ">
                        <div class="tab-pane active" id="1">
                            <h2>Private Documents</h2>
                            @if($privateDocuments->isEmpty())
                                <p>No private documents found.</p>
                            @else
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>File Name</th>
                                        <th>Url</th>
                                        <th>Language</th>
                                        <th>Team</th>
                                        <th>File</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($privateDocuments as $document)
                                        <tr>
                                            <td>
                                                <a href="{{ url('view-document/'. $document->id) }}"
                                                   class="doc">{{ $document->document_name }}</a>
                                            </td>
                                            <td>
                                                @if ($document->url)
                                                    <a href="{{ $document->url }}" target="_blank"
                                                       class="doc">{{ $document->url }}</a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $document->language }}</td>
                                            <td>{{ $document->team }}</td>
                                            <td>
                                                @if ($document->document)
                                                    <a href="{{ url('documents/' . $document->document) }}" class="doc"
                                                       download>Download</a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($document->description,20) }}</td>
                                            <td>{{ $document->created_at->format('d M, Y') }}</td>
                                            <td>
                                                <a href="{{ url('/edit-document/'. $document->id) }}">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="{{ url('/delete-document/'. $document->id) }}">
                                                    <i class="fas fa-trash-alt del"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                        <div class="tab-pane" id="2">
                            <h2>Public Documents</h2>
                            @if($publicDocuments->isEmpty())
                                <p>No public documents found.</p>
                            @else
                                <table class="table table-hover">
                                    <thead>
                                    <tr>
                                        <th>File Name</th>
                                        <th>Url</th>
                                        <th>Language</th>
                                        <th>Team</th>
                                        <th>File</th>
                                        <th>Description</th>
                                        <th>User Name</th>
                                        <th class="date">Date</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($publicDocuments as $document)
                                        <tr>
                                            <td>
                                                <a href="{{ url('view-document/'. $document->id) }}"
                                                   class="doc">{{ $document->document_name }}</a>
                                            </td>
                                            <td>
                                                @if ($document->url)
                                                    <a href="{{ $document->url }}" target="_blank"
                                                       class="doc">{{ $document->url }}</a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ $document->language }}</td>
                                            <td>{{ $document->team }}</td>
                                            <td>
                                                @if ($document->document)
                                                    <a href="{{ url('documents/' . $document->document) }}" class="doc"
                                                       download>Download</a>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($document->description,20) }}</td>
                                            <td>{{ $document->user->name }}</td>
                                            <td>{{ $document->created_at->format('d M, Y') }}</td>
                                            <td>
                                                @if(Auth::id() == $document->user->id)
                                                    <a href="{{ url('edit-document/'. $document->id) }}">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ url('delete-document'. $document->id) }}">
                                                        <i class="fas fa-trash-alt del"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

