<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmergencyAlert;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class EmergencyAlertController extends Controller
{
    private function getParentId(): int
    {
        if (Auth::check() && class_exists(\App\Models\ParentGuardian::class)) {
            $parent = \App\Models\ParentGuardian::where('userID', Auth::id())->first();
            if ($parent) {
                return $parent->parentID;
            }
        }
        return 1;
    }

    // GET /alerts -> Emergency Alerts History & SOS Trigger Simulator
    public function index()
    {
        $alerts = EmergencyAlert::orderByDesc('alertDateTime')->get();
        return view('alerts.index', compact('alerts'));
    }

    // POST /emergency-sos -> Trigger Emergency SOS from Child AAC Mode or Alert Page
    public function triggerSos(Request $request)
    {
        $childID = (int) $request->input('childID', 1);
        $parentID = $this->getParentId();
        $childName = 'Your child';

        if (class_exists(\App\Models\Child::class)) {
            $child = \App\Models\Child::find($childID);
            if ($child) {
                $parentID = $child->parentID ?? $parentID;
                $childName = $child->fullName ?? $childName;
            }
        }

        $alert = EmergencyAlert::create([
            'childID' => $childID,
            'alertDateTime' => now(),
        ]);

        Notification::create([
            'parentID' => $parentID,
            'alertID' => $alert->alertID,
            'screeningID' => null,
            'message' => "🚨 EMERGENCY SOS ALERT: {$childName} pressed the Emergency SOS button at " . now()->format('d M Y, h:i A') . "!",
            'createdDateTime' => now(),
            'deliveryStatus' => 'Sent',
            'isRead' => false,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'alertID' => $alert->alertID,
                'message' => 'Emergency SOS alert sent to parent/guardian.',
            ]);
        }

        return back()->with('sos_sent', 'Emergency SOS Alert triggered and delivered to your Notification Inbox!');
    }
}