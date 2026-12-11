<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $messages = ContactMessage::when($request->search, fn($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")->orWhere('subject', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', compact('messages'));
    }

    public function update(Request $request, ContactMessage $message)
    {
        $message->update([
            'is_read' => $request->boolean('is_read', true),
            'admin_notes' => $request->input('admin_notes', $message->admin_notes),
        ]);

        return back()->with('success', 'Status & catatan pesan berhasil diperbarui.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }

    public function exportCsv()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="contact-messages-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nama', 'Email', 'No. WhatsApp', 'Subjek', 'Pesan', 'Status Dibaca', 'Catatan Admin', 'Tanggal Masuk']);

            ContactMessage::latest()->chunk(100, function ($rows) use ($file) {
                foreach ($rows as $row) {
                    fputcsv($file, [
                        $row->id, $row->name, $row->email, $row->phone,
                        $row->subject, $row->message,
                        $row->is_read ? 'Sudah Dibaca' : 'Belum Dibaca',
                        $row->admin_notes, $row->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}