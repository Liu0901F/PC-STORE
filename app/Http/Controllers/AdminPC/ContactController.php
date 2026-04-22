<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::orderBy('id', 'desc')->paginate(10);
        return view('admin_pc.contacts.index', compact('contacts'));
    }

    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin_pc.contacts.reply', compact('contact'));
    }

    // Xử lý phản hồi và cập nhật trạng thái (1.0đ)
    public function update(Request $request, $id)
    {
        $contact = Contact::findOrFail($id);
        
        $request->validate([
            'reply' => 'required|string',
        ]);

        $contact->update([
            'reply' => $request->reply,
            'status' => 1, // Đã phản hồi
        ]);

        return redirect()->route('pc_admin.contacts.index')->with('success', 'Đã lưu phản hồi và cập nhật trạng thái liên hệ thành công!');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('pc_admin.contacts.index')->with('success', 'Đã xóa liên hệ.');
    }
}
