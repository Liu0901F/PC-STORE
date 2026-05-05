<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactReply;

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

        // Gửi email phản hồi cho khách hàng
        try {
            Mail::to($contact->email)->send(new ContactReply($contact, $request->reply));
        } catch (\Exception $e) {
            \Log::error('Lỗi gửi email phản hồi liên hệ: ' . $e->getMessage());
        }

        return redirect()->route('pc_admin.contacts.index')->with('success', 'Đã gửi phản hồi và cập nhật trạng thái thành công!');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('pc_admin.contacts.index')->with('success', 'Đã xóa liên hệ.');
    }
}
