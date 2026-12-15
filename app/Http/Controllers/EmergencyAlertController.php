<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\EmergencyAlert;
use App\Models\Notification;
use App\Models\ParentGuardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmergencyAlertController extends Controller
{
    private function getParentId(): int
    {
        if (Auth::check()) {
            $parent = ParentGuardian::where('user_id', Auth::id())->first();
            if ($parent) {
                return (int) $parent->user_id;
            }
        }

        return (int) (ParentGuardian::value('user_id') ?? 1);
    }

    // GET /alerts -> Emergency Alerts History & SOS Trigger Simulator
    public function index()
    {
        $alerts = EmergencyAlert::orderByDesc('alert_datetime')->get();
        return view('alerts.index', compact('alerts'));
    }

    // GET /emergency-sos -> Quick Emergency SOS Screen
    public function sosPage()
    {
        if (view()->exists('alerts.sos')) {
            $alerts = EmergencyAlert::orderByDesc('alert_datetime')->take(5)->get();
            return view('alerts.sos', compact('alerts'));
        }

        return redirect()->route('alerts.index');
    }

    // POST /emergency-sos -> Trigger Emergency SOS from Child AAC Mode or Alert Page
    public function triggerSos(Request $request)
    {
        $childID = (int) $request->input('childID', 1);
        $parentID = $this->getParentId();

        $child = Child::find($childID)
            ?? Child::where('parent_id', $parentID)->first()
            ?? Child::first();

        if (!$child) {
            return back()->with('error', 'No registered child profile found to trigger an emergency alert.');
        }

        $alert = EmergencyAlert::create([
            'child_id' => $child->id,
            'parent_id' => $child->parent_id,
            'alert_datetime' => now(),
        ]);

        Notification::create([
            'parent_id' => $child->parent_id,
            'alert_id' => $alert->id,
            'screening_id' => null,
            'message' => "🚨 EMERGENCY SOS ALERT: {$child->full_name} pressed the Emergency SOS button at " . now()->format('d M Y, h:i A') . "!",
            'created_datetime' => now(),
            'delivery_status' => 'Delivered',
            'is_read' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'alertID' => $alert->id,
                'message' => 'Emergency SOS alert sent to parent/guardian.',
            ]);
        }

        return back()->with('sos_sent', 'Emergency SOS Alert triggered and delivered to your Notification Inbox!');
    }
}