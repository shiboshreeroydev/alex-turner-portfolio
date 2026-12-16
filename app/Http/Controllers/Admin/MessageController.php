<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
class MessageController extends Controller
{
    public function index()
    {
        return view('admin.messages', [
            'messages' => ContactMessage::latest()->paginate(20),
            'unread' => ContactMessage::where('is_read', false)->count(),
        ]);
    }
    public function show(ContactMessage $message)
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }
        return view('admin.message-show', compact('message'));
    }
    public function markRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return back()->with('toast', 'Message marked as read.');
    }
    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('toast', 'Message deleted.');
    }
}
