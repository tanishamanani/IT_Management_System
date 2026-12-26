<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactModel;

class ContactController extends Controller
{
    public function index()
{
    // Fetch all contact messages
    $messages = ContactModel::all();
    return view('admin.contact.index', compact('messages'));
}

public function destroy($id)
{
    try {
        $message = ContactModel::findOrFail($id);
        $message->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Deleted successfully'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 0, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}
}
