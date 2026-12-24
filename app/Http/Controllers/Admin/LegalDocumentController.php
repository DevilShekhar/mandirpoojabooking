<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LegalDocumentController extends Controller
{
    
    public function index()
    {
        $documents = LegalDocument::with(['creator','updater'])->latest()->get();
        return view('admin.legal-documents.index',compact('documents'));
    }

    public function create()
    {
        return view('admin.legal-documents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ], [
            'name.required' => 'Please enter document name.',
            'title.required' => 'Please enter document title.',
            'file.required' => 'Please upload a document.',
            'file.mimes' => 'Only PDF, DOC and DOCX files are allowed.',
            'file.max' => 'File size must not exceed 10 MB.',
        ]);
        $uploadedFile = $request->file('file');
        $originalName = $uploadedFile->getClientOriginalName();
        $filename = Str::slug(
            pathinfo($originalName, PATHINFO_FILENAME)
        ) . '.' . strtolower($uploadedFile->getClientOriginalExtension());
        $filename = time() . '_' . $filename;
        $path = $uploadedFile->storeAs('legal-documents',$filename,'local');
        if (!$path) {
            return back()->withInput()->with('error', 'Unable to upload document.');
        }
        LegalDocument::create([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'file' => $path,
            'status' => 1,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);
        return redirect()->route('legal-documents.index')->with('success', 'Legal document uploaded successfully.');
    }

    public function show(LegalDocument $legal_document)
    {
        return view('admin.legal-documents.show', compact('legal_document'));
    }

    public function edit(LegalDocument $legal_document)
    {
        return view('admin.legal-documents.edit',compact('legal_document'));
    }

    public function update(Request $request, LegalDocument $legal_document)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'status' => ['required', 'in:0,1'],
        ], [
            'name.required' => 'Please enter document name.',
            'title.required' => 'Please enter document title.',
            'file.mimes' => 'Only PDF, DOC and DOCX files are allowed.',
            'file.max' => 'File size must not exceed 10 MB.',
            'status.required' => 'Please select document status.',
            'status.in' => 'Invalid document status.',
        ]);
        $data = [
            'name' => $validated['name'],
            'title' => $validated['title'],
            'status' => $validated['status'],
            'updated_by' => Auth::id(),
        ];
        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            $originalName = $uploadedFile->getClientOriginalName();
            $filename = Str::slug(
                pathinfo($originalName, PATHINFO_FILENAME)
            ) . '.' . strtolower($uploadedFile->getClientOriginalExtension());
            $filename = time() . '_' . $filename;
            $newPath = $uploadedFile->storeAs(
                'legal-documents',
                $filename,
                'local'
            );
            if (!$newPath) {
                return back()->withInput()->with('error', 'Unable to upload new document.');
            }
            $oldPath = $legal_document->file;
            $data['file'] = $newPath;
            $legal_document->update($data);
            if ($oldPath && Storage::disk('local')->exists($oldPath)) {
                Storage::disk('local')->delete($oldPath);
            }
        } else {
            $legal_document->update($data);
        }
        return redirect()->route('legal-documents.index')->with('success', 'Legal document updated successfully.');
    }

    public function destroy(LegalDocument $legal_document)
    {
        $legal_document->update(['status' => 0,]);   
        return redirect()->route('legal-documents.index')->with('success', 'Legal document deleted successfully.');
    }

    public function download(LegalDocument $legal_document)
    {
        $extension = strtolower(
            pathinfo($legal_document->file, PATHINFO_EXTENSION)
        );
        $filename = Str::slug($legal_document->name). '.' . $extension;
        return Storage::disk('local')->download($legal_document->file,$filename);
    }
    public function view($id)
    {
        $document = LegalDocument::findOrFail($id);
        return Storage::disk('local')->response($document->file,basename($document->file));
    }
}