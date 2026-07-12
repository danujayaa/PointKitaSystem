<?php

namespace App\Http\Controllers\Help;

use App\Http\Controllers\Controller;
use App\Models\Help\SupportCategory;
use App\Models\Help\SupportTicket;
use App\Models\Help\SupportTicketAttachment;
use App\Models\Store\StoreMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with('category')
            ->where('user_id', Auth::id());

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('ticket_no', 'like', '%' . $request->q . '%')
                    ->orWhere('subject', 'like', '%' . $request->q . '%')
                    ->orWhere('description', 'like', '%' . $request->q . '%');
            });
        }

        $tickets = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();


        /*
    |--------------------------------------------------------------------------
    | Data untuk Drawer Javascript
    |--------------------------------------------------------------------------
    */
        $ticketData = $tickets->getCollection()
            ->mapWithKeys(function ($ticket) {

                return [
                    $ticket->id => [
                        'id'          => $ticket->id,
                        'number'      => $ticket->ticket_no,
                        'subject'     => $ticket->subject,
                        'description' => $ticket->description,

                        'category'    => $ticket->category?->name,

                        'status'      => $ticket->status,

                        'status_label' => $ticket->status_label,
                        'status_color' => $ticket->status_color,

                        'attachment' => $ticket->attachments->map(function ($file) {
                            return $file->file_path;
                        }),

                        'created'     => $ticket->created_at
                            ->format('d M Y H:i'),

                        'updated'     => $ticket->updated_at
                            ->diffForHumans(),
                    ]
                ];
            });


        /*
    |--------------------------------------------------------------------------
    | Statistik kartu atas
    |--------------------------------------------------------------------------
    */

        $baseQuery = SupportTicket::where(
            'user_id',
            Auth::id()
        );

        $countTicket = (clone $baseQuery)->count();

        $countSent = (clone $baseQuery)
            ->where('status', 'sent')
            ->count();

        $countProcess = (clone $baseQuery)
            ->whereIn('status', [
                'open',
                'process'
            ])
            ->count();

        $countDone = (clone $baseQuery)
            ->whereIn('status', [
                'resolved',
                'closed'
            ])
            ->count();


        return view(
            'ticket.index',
            compact(
                'tickets',
                'ticketData',
                'countTicket',
                'countSent',
                'countProcess',
                'countDone'
            )
        );
    }

    public function create()
    {
        $categories = SupportCategory::where(
            'is_active',
            true
        )
            ->orderBy('sort_order')
            ->get();

        return view(
            'ticket.create',
            compact('categories')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'support_category_id' => [
                'required',
                'exists:support_categories,id'
            ],
            'subject' => [
                'required',
                'string',
                'max:150'
            ],
            'description' => [
                'required',
                'string'
            ],
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ],
        ]);

        $store = StoreMember::where(
            'user_id',
            Auth::id()
        )
            ->firstOrFail()
            ->store;


        DB::transaction(function () use ($request, $store) {

            $ticket = SupportTicket::create([
                'store_id' => $store->id,
                'user_id' => Auth::id(),

                'ticket_no' => 'PK-' . now()->format('ymdHis') . '-' . strtoupper(Str::random(4)),

                'support_category_id' =>
                $request->support_category_id,

                'subject' =>
                $request->subject,

                'description' =>
                $request->description,
            ]);


            if ($request->hasFile('attachment')) {

                $path = $request->file('attachment')
                    ->store('support/tickets', 'public');

                SupportTicketAttachment::create([
                    'ticket_id' => $ticket->id,
                    'file_path' => $path,
                ]);
            }
        });


        return redirect()
            ->route('ticket.index')
            ->with(
                'success',
                'Tiket berhasil dikirim.'
            );
    }

    public function edit($id)
    {
        $categories = SupportCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $ticket = SupportTicket::with('attachments')
            ->findOrFail($id);

        return view('ticket.edit', compact('ticket', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $ticket = SupportTicket::findOrFail($id);

        $ticket->update([
            'subject' => $request->subject,
            'category' => $request->category,
            'description' => $request->description,
        ]);

        if ($request->hasFile('attachment')) {

            $file = $request->file('attachment');
            $path = $file->store('support/tickets', 'public');

            // ambil file lama
            $old = $ticket->attachments()->latest()->first();

            if ($old) {

                // hapus file fisik lama
                if ($old->file_path && Storage::disk('public')->exists($old->file_path)) {
                    Storage::disk('public')->delete($old->file_path);
                }

                // UPDATE record lama (bukan create baru)
                $old->update([
                    'file_path' => $path,
                ]);
            } else {

                // kalau belum ada, baru create
                $ticket->attachments()->create([
                    'ticket_id' => $ticket->id,
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->route('ticket.index')
            ->with('success', 'Tiket berhasil diupdate');
    }

    public function close(SupportTicket $ticket)
    {
        if ($ticket->status !== 'sent') {
            return back()->with(
                'error',
                'Pengaduan tidak dapat dibatalkan.'
            );
        }

        $ticket->update([
            'status' => 'closed',
        ]);

        return back()->with(
            'success',
            'Pengaduan berhasil dibatalkan.'
        );
    }
}
