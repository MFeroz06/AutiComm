<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Screening;
use App\Models\ScreeningResponse;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class ScreeningController extends Controller
{
    private function getParentId(): int
    {
        if (Auth::check() && class_exists(\App\Models\ParentGuardian::class)) {
            $parent = \App\Models\ParentGuardian::where('userID', Auth::id())->first();
            if ($parent) {
                return $parent->parentID;
            }
        }
        return 1; // Fallback demo parentID when testing standalone
    }

    private function getChildrenList(int $parentID)
    {
        if (class_exists(\App\Models\Child::class)) {
            $children = \App\Models\Child::where('parentID', $parentID)->get();
            if ($children->isNotEmpty()) {
                return $children;
            }
        }

        // Fallback demo child list when Module 1 Child table isn't seeded yet
        return collect([
            (object) [
                'childID' => 1,
                'parentID' => $parentID,
                'fullName' => 'Aiden (Demo Child)',
                'screeningStatus' => 'Not Screened',
            ]
        ]);
    }

    // GET /screening -> Choose child & view screening history
    public function index()
    {
        $parentID = $this->getParentId();
        $children = $this->getChildrenList($parentID);
        $screenings = Screening::where('parentID', $parentID)
            ->orderByDesc('screeningDateTime')
            ->get();

        return view('screening.index', compact('children', 'screenings'));
    }

    // POST /screening/start -> Start new screening or resume incomplete one
    public function start(Request $request)
    {
        $request->validate([
            'childID' => 'required|integer',
        ]);

        $parentID = $this->getParentId();
        $childID = (int) $request->input('childID');

        $screening = Screening::where('parentID', $parentID)
            ->where('childID', $childID)
            ->where('screeningStatus', 'Incomplete')
            ->latest('screeningID')
            ->first();

        if (!$screening) {
            $screening = Screening::create([
                'parentID' => $parentID,
                'childID' => $childID,
                'screeningDateTime' => now(),
                'screeningStatus' => 'Incomplete',
                'totalScore' => 0,
                'riskLevel' => null,
            ]);
        }

        // Jump to the first page that isn't fully answered yet
        $answeredCount = ScreeningResponse::where('screeningID', $screening->screeningID)->count();
        $nextPage = min(4, intdiv($answeredCount, 5) + 1);

        return redirect()->route('screening.page', [
            'screeningID' => $screening->screeningID,
            'page' => $nextPage,
        ]);
    }

    // GET /screening/{screeningID}/page/{page} -> Show 5 questions for page 1..4
    public function showPage(int $screeningID, int $page)
    {
        abort_if($page < 1 || $page > 4, 404);

        $screening = Screening::findOrFail($screeningID);
        $questions = Question::where('pageNumber', $page)
            ->orderBy('questionNumber')
            ->get();

        $existingAnswers = ScreeningResponse::where('screeningID', $screeningID)
            ->whereIn('questionID', $questions->pluck('questionID'))
            ->pluck('answer', 'questionID')
            ->toArray();

        return view('screening.page', compact('screening', 'page', 'questions', 'existingAnswers'));
    }

    // POST /screening/{screeningID}/page/{page} -> Save 5 answers and advance or finish
    public function storePage(Request $request, int $screeningID, int $page)
    {
        abort_if($page < 1 || $page > 4, 404);

        $screening = Screening::findOrFail($screeningID);
        $questions = Question::where('pageNumber', $page)
            ->orderBy('questionNumber')
            ->get();

        $rules = [];
        foreach ($questions as $q) {
            $rules["answers.{$q->questionID}"] = 'required|in:Yes,No';
        }
        $validated = $request->validate($rules, [
            'answers.*.required' => 'Please select Yes or No for every question on this page.',
        ]);

        foreach ($questions as $q) {
            $answer = $validated['answers'][$q->questionID];
            $itemScore = ($answer === $q->riskAnswer) ? 1 : 0;

            ScreeningResponse::updateOrCreate(
                [
                    'screeningID' => $screening->screeningID,
                    'questionID' => $q->questionID,
                ],
                [
                    'answer' => $answer,
                    'itemScore' => $itemScore,
                ]
            );
        }

        // If not on the final page (Page 4), go to next page
        if ($page < 4) {
            return redirect()->route('screening.page', [
                'screeningID' => $screening->screeningID,
                'page' => $page + 1,
            ]);
        }

        // Page 4 submitted: calculate final M-CHAT-R total score & risk tier
        $totalScore = ScreeningResponse::where('screeningID', $screening->screeningID)->sum('itemScore');

        if ($totalScore <= 2) {
            $riskLevel = 'Low Risk';
        } elseif ($totalScore <= 7) {
            $riskLevel = 'Medium Risk';
        } else {
            $riskLevel = 'High Risk';
        }

        $screening->update([
            'screeningStatus' => 'Completed',
            'totalScore' => $totalScore,
            'riskLevel' => $riskLevel,
            'screeningDateTime' => now(),
        ]);

        // Update Module 1 Child status if available
        if (class_exists(\App\Models\Child::class)) {
            $child = \App\Models\Child::find($screening->childID);
            if ($child && isset($child->screeningStatus)) {
                $child->update(['screeningStatus' => "Screened ({$riskLevel})"]);
            }
        }

        // Automatically create Module 3 Notification for the parent
        Notification::create([
            'parentID' => $screening->parentID,
            'alertID' => null,
            'screeningID' => $screening->screeningID,
            'message' => "M-CHAT-R Screening Completed: Score {$totalScore}/20 ({$riskLevel}). Tap to view results and recommendations.",
            'createdDateTime' => now(),
            'deliveryStatus' => 'Sent',
            'isRead' => false,
        ]);

        return redirect()->route('screening.result', ['screeningID' => $screening->screeningID]);
    }

    // GET /screening/result/{screeningID} -> Display score, risk badge, and recommendations
    public function result(int $screeningID)
    {
        $screening = Screening::with(['responses.question'])->findOrFail($screeningID);
        return view('screening.result', compact('screening'));
    }

    // READ: GET /screening/questions -> Admin Question Bank UI
    public function manageQuestions()
    {
        $this->authorizeAdmin();

        $questions = Question::orderBy('pageNumber')
            ->orderBy('questionNumber')
            ->get();

        return view('screening.questions', compact('questions'));
    }

    // CREATE: POST /screening/questions -> Add a new question
    public function storeQuestion(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'questionNumber' => 'required|integer|min:1',
            'pageNumber'     => 'required|integer|min:1|max:4',
            'questionText'   => 'required|string|max:1000',
            'riskAnswer'     => 'required|in:Yes,No',
        ]);

        Question::create($validated);

        return redirect()->route('screening.questions.index')
            ->with('success', 'New M-CHAT-R question added successfully.');
    }

    // UPDATE: PUT /screening/questions/{questionID} -> Edit existing question
    public function updateQuestion(Request $request, int $questionID)
    {
        $this->authorizeAdmin();

        $question = Question::findOrFail($questionID);

        $validated = $request->validate([
            'questionNumber' => 'required|integer|min:1',
            'pageNumber'     => 'required|integer|min:1|max:4',
            'questionText'   => 'required|string|max:1000',
            'riskAnswer'     => 'required|in:Yes,No',
        ]);

        $question->update($validated);

        return redirect()->route('screening.questions.index')
            ->with('success', "Question #{$question->questionNumber} updated successfully.");
    }

    // DELETE: DELETE /screening/questions/{questionID} -> Delete a question
    public function destroyQuestion(int $questionID)
    {
        $this->authorizeAdmin();

        $question = Question::findOrFail($questionID);
        $question->delete();

        return redirect()->route('screening.questions.index')
            ->with('success', 'Question deleted from the question bank.');
    }

}