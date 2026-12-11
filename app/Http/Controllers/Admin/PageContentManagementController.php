<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\PageContent;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageContentManagementController extends Controller
{
    public function index(): View
    {
        $pages = PageContent::query()->orderBy('id')->get();
        $messages = ContactMessage::query()
            ->orderByRaw("CASE WHEN status = 'unread' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.pages.index', [
            'pages' => $pages,
            'messages' => $messages,
        ]);
    }

    public function update(Request $request, PageContent $page): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $page->update([
            'title' => $validated['title'],
            'meta_description' => $validated['meta_description'] ?? null,
            'content' => HtmlSanitizer::clean($validated['content']),
        ]);

        AuditLog::record('page.updated', 'PageContent', $page->page_key, "Memperbarui halaman statis {$page->page_key}");

        return back()->with('swal_success', "Halaman \"{$page->title}\" berhasil diperbarui.");
    }

    public function markMessageStatus(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:unread,read,replied'],
        ]);

        $contactMessage->update(['status' => $validated['status']]);

        return back()->with('swal_success', 'Status pesan kontak berhasil diperbarui.');
    }
}
