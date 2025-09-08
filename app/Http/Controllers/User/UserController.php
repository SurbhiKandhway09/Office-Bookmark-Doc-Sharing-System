<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Support\Facades\Auth;
use App\Models\Document;

// Make sure to import the Document model

class UserController extends Controller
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
     * Show user dashboard.
     *
     * @return Renderable
     */
    public function userHome()
    {
        // Fetch public documents
        $publicDocuments = Document::where('is_private', false)->get();

        // Fetch private documents for the authenticated user
        $privateDocuments = Document::where(['user_id' => Auth::id(), 'is_private' => true])->get();

        // Pass the data to the view
        return view('user.dashboard', [
            'publicDocuments' => $publicDocuments,
            'privateDocuments' => $privateDocuments,
        ]);
    }

    public function view($documentId)
    {
        $document = Document::find($documentId);
        return view('user.view-document')->with(['document' => $document]);
    }
}
