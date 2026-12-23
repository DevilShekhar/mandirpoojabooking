<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GetHelp;
use App\Models\GetHelpEscalation;
use App\Models\GetHelpEscalationReply;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class GetHelpEscalationController extends Controller
{
    private function isAdmin($user): bool
    {
        return $user && $user->hasRole(['Admin', 'Super Admin']);
    }

    private function isExecutive($user): bool
    {
        return $user && $user->hasRole('Support Executive');
    }

    private function authorizeEscalation(GetHelpEscalation $escalation): void
    {
        $user = Auth::user();
        abort_unless($this->isAdmin($user) || ($this->isExecutive($user) && (int) $escalation->escalated_by === (int) $user->id), 403,
            'You are not authorized to access this escalation.'
        );
    }

    public function forward(Request $request, $id)
    {
        $user = Auth::user();
        abort_unless($this->isExecutive($user), 403);
        $validated = $request->validate([
            'escalation_remark' => 'required|string|max:5000',
        ]);
        $getHelp = GetHelp::findOrFail($id);
        abort_unless((int) $getHelp->assigned_to === (int) $user->id, 403, 'You are not assigned to this Get Help request.' );
        $existing = GetHelpEscalation::where('get_help_id', $getHelp->id)->whereNotIn('status', ['resolved', 'closed'])->first();
        if ($existing) {
            return redirect()->route('get-help-escalations.show', $existing->id)->with('info', 'This request already has an active escalation.');
        }
        $admin = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['Admin', 'Super Admin']);
        })->orderBy('id')->first();
        if (!$admin) {
            return back()->with('error','No Admin or Super Admin is available.');
        }
        $escalation = DB::transaction(function () use ($getHelp,$user,$admin,$validated) {
            $escalation = GetHelpEscalation::create([
                'get_help_id' => $getHelp->id,
                'ticket_number' => $getHelp->ticket_number,
                'escalated_by' => $user->id,
                'assigned_admin_id' => $admin->id,
                'escalation_remark' => $validated['escalation_remark'],
                'status' => 'pending',
                'escalated_at' => now(),
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);
            GetHelpEscalationReply::create([
                'escalation_id' => $escalation->id,
                'user_id' => $user->id,
                'remark' => $validated['escalation_remark'],
                'message_type' => 'internal',
                'status' => 'pending',
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);
            return $escalation;
        });
        return redirect()->route('get-help-escalations.show', $escalation->id)->with('success', 'Get Help successfully forwarded to Admin.');
    }
   
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && ($this->isAdmin($user) || $this->isExecutive($user)), 403,'Unauthorized access.');
        $query = GetHelpEscalation::with(['getHelp', 'escalatedBy', 'assignedAdmin', ]);
        if ($this->isExecutive($user)) {
            $query->where('escalated_by', $user->id);
        }
        $escalations = $query->latest('id')->get();
        return view('admin.get-help.escalation-index', compact('escalations'));
    }

    public function show($id)
    {
        $escalation = GetHelpEscalation::with(['getHelp.customer', 'escalatedBy', 'assignedAdmin', 'replies.user', ])->findOrFail($id);
        $this->authorizeEscalation($escalation);
        return view('admin.get-help.escalation-create', ['pageMode' => 'conversation','escalation' => $escalation,]);
    }

    public function reply(Request $request, $id)
    {
        $user = Auth::user();
        abort_unless($this->isAdmin($user) || $this->isExecutive($user), 403);
        $escalation = GetHelpEscalation::findOrFail($id);
        $this->authorizeEscalation($escalation);
        if (in_array($escalation->status, ['resolved', 'closed'])) {
            return back()->with(
                'error',
                'This escalation is already resolved or closed.'
            );
        }
        $validated = $request->validate([
            'remark' => 'required|string|max:5000',
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf,doc,docx',
                'max:5120',
            ],
            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'in_progress',
                    'returned',
                    'resolved',
                    'closed',
                ]),
            ],
        ]);
        DB::transaction(function () use ($request,$validated, $escalation, $user) {
            $attachmentPath = null;
            $attachmentName = null;
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $attachmentPath = $file->store(
                    'get-help-escalations',
                    'public'
                );
                $attachmentName = $file->getClientOriginalName();
            }
            GetHelpEscalationReply::create([
                'escalation_id' => $escalation->id,
                'user_id' => $user->id,
                'remark' => $validated['remark'],
                'attachment' => $attachmentPath,
                'attachment_name' => $attachmentName,
                'message_type' => 'internal',
                'status' => $validated['status'] ?? null,
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);
            $escalation->updated_by = $user->id;
            if ($this->isAdmin($user)) {
                $escalation->status = $validated['status'] ?? 'in_progress';
            } else {
                $escalation->status = 'in_progress';
            }
            if ($escalation->status === 'resolved') {
                $escalation->resolved_at = now();
            }
            $escalation->save();
        });
        return back()->with('success', 'Internal follow-up message successfully submitted.');
    }

    public function returnToExecutive(Request $request, $id)
    {
        $user = Auth::user();
        abort_unless($this->isAdmin($user), 403);
        $escalation = GetHelpEscalation::findOrFail($id);
        if (in_array($escalation->status, ['resolved', 'closed'])) {
            return back()->with(
                'error',
                'Resolved or closed escalations cannot be returned.'
            );
        }
        $validated = $request->validate([
            'remark' => 'required|string|max:5000',
        ]);
        DB::transaction(function () use ( $escalation,$user, $validated ) {
            GetHelpEscalationReply::create([
                'escalation_id' => $escalation->id,
                'user_id' => $user->id,
                'remark' => $validated['remark'],
                'message_type' => 'internal',
                'status' => 'returned',
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);
            $escalation->status = 'returned';
            $escalation->returned_at = now();
            $escalation->updated_by = $user->id;
            $escalation->save();
        });
        return back()->with(
            'success',
            'Escalation returned to Support Executive successfully.'
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $user = Auth::user();
        abort_unless($this->isAdmin($user), 403);
        $escalation = GetHelpEscalation::findOrFail($id);
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'in_progress',
                    'returned',
                    'resolved',
                    'closed',
                ]),
            ],
        ]);
        $escalation->status = $validated['status'];
        $escalation->updated_by = $user->id;
        $escalation->resolved_at = $validated['status'] === 'resolved' ? now() : null;
        if ($validated['status'] === 'returned') {
            $escalation->returned_at = now();
        }
        $escalation->save();
        return back()->with( 'success', 'Escalation status updated successfully.' );
    }

    public function create($id)
    {
        $user = Auth::user();
        abort_unless($this->isExecutive($user), 403);
        $getHelp = GetHelp::with('customer')->findOrFail($id);
        abort_unless((int) $getHelp->assigned_to === (int) $user->id, 403, 'You are not assigned to this request.' );
        return view('admin.get-help.escalation-create', [
            'pageMode' => 'forward',
            'getHelp' => $getHelp,
        ]);
    }
}