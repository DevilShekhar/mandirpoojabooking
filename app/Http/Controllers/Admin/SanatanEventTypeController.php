<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SanatanEventType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class SanatanEventTypeController extends Controller
{
    /**
     * Display all event types.
     */
    public function index()
    {
        $eventTypes = SanatanEventType::latest()->get();

        return view('admin.sanatan-event-types.index', compact('eventTypes'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.sanatan-event-types.create');
    }

    /**
     * Store new event type.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:sanatan_event_types,name',
            ],
            'status' => [
                'required',
                'in:0,1',
            ],
        ]);

        SanatanEventType::create([
            'name'       => $validated['name'],
            'status'     => $validated['status'],
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('sanatan-event-types.index')
            ->with('success', 'Sanatan event type created successfully.');
    }

    /**
     * Display a specific event type.
     */
    public function show(SanatanEventType $sanatan_event_type)
    {
        return view(
            'admin.sanatan-event-types.show',
            compact('sanatan_event_type')
        );
    }

    /**
     * Show edit form.
     */
    public function edit(SanatanEventType $sanatan_event_type)
    {
        return view(
            'admin.sanatan-event-types.edit',
            compact('sanatan_event_type')
        );
    }

    /**
     * Update event type.
     */
    public function update(Request $request, SanatanEventType $sanatan_event_type)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sanatan_event_types', 'name')
                    ->ignore($sanatan_event_type->id),
            ],
            'status' => [
                'required',
                'in:0,1',
            ],
        ]);

        $sanatan_event_type->update([
            'name'       => $validated['name'],
            'status'     => $validated['status'],
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('sanatan-event-types.index')
            ->with('success', 'Sanatan event type updated successfully.');
    }

    /**
     * Delete event type.
     */
    public function destroy(SanatanEventType $sanatan_event_type)
    {
        $sanatan_event_type->update([
            'status'     => 0,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('sanatan-event-types.index')
            ->with('success', 'Sanatan event type deactivated successfully.');
    }
}