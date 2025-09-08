<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminDocumentController extends Controller
{
     /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show create document.
     *
     * @return Renderable
     */
    public function create()
    {
        return view('admin.create-document');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'documentName' => ['required', 'string', 'max:255'],
            'url' => ['nullable', 'url'],
            'language' => ['required', 'string', 'max:255'],
            'team' => ['required', 'string', 'max:255'],
            'isPrivate' => ['required'],
            'document' => ['nullable', 'file'],
            'description' => ['required', 'string'],
        ]);
    }

    public function store(Request $request)
    {
        $this->validator($request->all())->validate();

        $user = Auth::user();
        $newDocument = new Document();
        $newDocument->document_name = $request->documentName;
        $newDocument->url = $request->url;
        $newDocument->language = $request->language;
        $newDocument->team = $request->team;
        $newDocument->is_private = $request->isPrivate;
        $newDocument->description = $request->description;

        if (!($request->hasFile('document')) && ($request->url == "" || $request->url == NULL)) {
            return redirect()->back()->with('error', "Sorry! Either upload a file or else input data in the url input field.");
        } else {
            if ($request->hasFile('document')) {

                if (!is_dir("documents")) {
                    mkdir("documents", 0777, true);
                }

                $upload_file = $request->file('document');
                $name = $upload_file->getClientOriginalName();
                $file_name = time() . '_' . $name;
                $destinationPath = public_path('documents/');
                $upload_file->move($destinationPath, $file_name);
                $newDocument->document = $file_name;
            }
        }

        $user->documents()->save($newDocument);

        return redirect()->route('adminHome');
    }

    /**
     * Show edit document.
     *
     * @return Renderable
     */
    public function edit($documentId)
    {
        $document = Document::find($documentId);
        return view('admin.edit-document')->with(['document' => $document]);
    }

    public function update(Request $request)
    {
        $this->validator($request->all())->validate();

        $existingDocument = Document::find($request->documentId);
        $existingDocument->document_name = $request->documentName;
        $existingDocument->url = $request->url;
        $existingDocument->language = $request->language;
        $existingDocument->team = $request->team;
        $existingDocument->is_private = $request->isPrivate;
        $existingDocument->description = $request->description;

        if (!($request->hasFile('document')) && ($request->url == "" || $request->url == NULL) && ($existingDocument->document == "" || $existingDocument->document == NULL)) {
            return redirect()->back()->with('error', "Sorry! Either upload a file or else input data in the url input field.");
        } else {
            if ($request->hasFile('document')) {

                if (!is_dir("documents")) {
                    mkdir("documents", 0777, true);
                }

                // If there is an existing file, delete it
                if ($existingDocument->document != "" || $existingDocument->document != NULL) {
                    unlink(public_path('documents/' . $existingDocument->document));
                }

                $upload_file = $request->file('document');
                $name = $upload_file->getClientOriginalName();
                $file_name = time() . '_' . $name;
                $destinationPath = public_path('documents/');
                $upload_file->move($destinationPath, $file_name);



                // Update the document field
                $existingDocument->document = $file_name;
            }
        }

        $existingDocument->save();

        return redirect()->route('adminHome');
    }

    public function destroy($documentId)
    {
        $document = Document::find($documentId);
        // If there is an existing file, delete it
        if ($document->document != "" || $document->document != NULL) {
            unlink(public_path('documents/' . $document->document));
        }

        $document->delete();

        return redirect()->route('adminHome');
    }
}



