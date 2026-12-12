<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Mail\BookingConfirmedMail;
use App\Models\Consultation;
use App\Models\ConsultationSlot;
use App\Models\Lead;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        $slots = ConsultationSlot::query()
            ->where('is_active', true)
            ->where('is_booked', false)
            ->whereDate('slot_date', '>=', today())
            ->orderBy('slot_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn (ConsultationSlot $slot) => $slot->slot_date->format('Y-m-d'));

        return view('public.bookings.index', [
            'slotsByDate' => $slots,
            'services' => module_enabled('services') ? Service::published()->get() : collect(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (filled($request->input('website'))) {
            return back()->with('status', 'Booking received.');
        }

        $validated = $request->validate([
            'consultation_slot_id' => ['required', 'integer', 'exists:consultation_slots,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:150'],
            'topic' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $consultation = DB::transaction(function () use ($validated) {
            $slot = ConsultationSlot::query()->lockForUpdate()->findOrFail($validated['consultation_slot_id']);

            if ($slot->is_booked || ! $slot->is_active) {
                return null;
            }

            $slot->update(['is_booked' => true]);

            $lead = Lead::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'company' => $validated['company'] ?? null,
                'service_id' => $validated['service_id'] ?? null,
                'source' => 'consultation_booking',
                'stage' => 'qualified',
                'notes' => "Booked consultation on {$slot->slot_date->format('Y-m-d')} {$slot->start_time}-{$slot->end_time}.\nTopic: {$validated['topic']}",
            ]);

            return Consultation::create([
                'consultation_slot_id' => $slot->id,
                'lead_id' => $lead->id,
                'service_id' => $validated['service_id'] ?? null,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'company' => $validated['company'] ?? null,
                'topic' => $validated['topic'],
                'status' => 'confirmed',
                'confirmation_token' => Str::random(40),
            ]);
        });

        if (! $consultation) {
            return back()->withErrors(['consultation_slot_id' => 'That time slot was just booked. Please select another available slot.'])->withInput();
        }

        $consultation->load('slot');
        Mail::to($consultation->email)->queue(new BookingConfirmedMail($consultation));

        return redirect()->route('bookings.confirmed', $consultation->confirmation_token);
    }

    public function confirmed(string $token): View
    {
        $consultation = Consultation::with(['slot', 'service'])->where('confirmation_token', $token)->firstOrFail();

        return view('public.bookings.confirmed', ['consultation' => $consultation]);
    }
}
