<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Support\Renderable;
use App\Models\Document; // Import the Document model

class AdminController extends Controller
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
     * Show admin dashboard.
     *
     * @return Renderable
     */
    public function adminHome()
    {
        // Fetch public documents
        $publicDocuments = Document::where('is_private', false)->get();

        // Fetch all private documents
        $privateDocuments = Document::where('is_private', true)->get();

        // Pass the data to the view
        return view('admin.dashboard', [
            'publicDocuments' => $publicDocuments,
            'privateDocuments' => $privateDocuments,
        ]);
    }

    /**
     * View a specific document.
     *
     * @param int $documentId
     * @return Renderable
     */
    public function view($documentId)
    {
        $document = Document::find($documentId);
        return view('admin.view-document')->with(['document' => $document]);
    }
}
