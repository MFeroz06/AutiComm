<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Notification;
use App\Models\ParentGuardian;
use App\Models\Question;
use App\Models\Screening;
use App\Models\ScreeningResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScreeningController extends Controller
{
    private function authorizeAdmin(): void
    {
        $user = Auth::user();
        $isAdmin = $user && (
            (method_exists($user, 'isAdmin') && $user->isAdmin()) ||
            in_array(strtolower(trim($user->role ?? '')), ['ngo admin', 'ngo administrator', 'admin'])
        );

        abort_unless($isAdmin, 403, 'Unauthorized: Only NGO Administrators can manage M-CHAT-R questions.');
    }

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

    private function getChildrenList(int $parentID)
    {
        $children = Child::where('parent_id', $parentID)->where('is_active', true)->get();

        if ($children->isEmpty()) {
            $children = Child::where('is_active', true)->get();
        }

        return $children;
    }

    // GET /screening -> Choose child & view screening history
    public function index()
    {
        $parentID = $this->getParentId();
        $children = $this->getChildrenList($parentID);
        $screenings = Screening::where('parent_id', $parentID)
            ->orderByDesc('screening_datetime')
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

        $child = Child::find($childID)
            ?? Child::where('parent_id', $parentID)->first()
            ?? Child::first();

        if (!$child) {
            return redirect()->route('children.create')
                ->with('error', 'Please register a child profile first before starting an M-CHAT-R screening.');
        }

        $childID = (int) $child->id;
        $parentID = (int) $child->parent_id;

        $screening = Screening::where('parent_id', $parentID)
            ->where('child_id', $childID)
            ->where('screening_status', 'Incomplete')
            ->latest('id')
            ->first();

        if (!$screening) {
            $screening = Screening::create([
                'parent_id' => $parentID,
                'child_id' => $childID,
                'screening_datetime' => now(),
                'screening_status' => 'Incomplete',
                'total_score' => 0,
                'risk_level' => null,
            ]);
        }

        $answeredCount = ScreeningResponse::where('screening_id', $screening->id)->count();
        $nextPage = min(4, intdiv($answeredCount, 5) + 1);

        return redirect()->route('screening.page', [
            'screeningID' => $screening->id,
            'page' => $nextPage,
        ]);
    }

    // GET /screening/{screeningID}/page/{page} -> Show 5 questions for page 1..4
    public function showPage(int $screeningID, int $page)
    {
        abort_if($page < 1 || $page > 4, 404);

        $screening = Screening::findOrFail($screeningID);
        $questions = Question::where('page_number', $page)
            ->orderBy('question_number')
            ->get();

        $existingAnswers = ScreeningResponse::where('screening_id', $screeningID)
            ->whereIn('question_id', $questions->pluck('id'))
            ->pluck('answer', 'question_id')
            ->toArray();

        return view('screening.page', compact('screening', 'page', 'questions', 'existingAnswers'));
    }

    // POST /screening/{screeningID}/page/{page} -> Save 5 answers and advance or finish
    public function storePage(Request $request, int $screeningID, int $page)
    {
        abort_if($page < 1 || $page > 4, 404);

        $screening = Screening::findOrFail($screeningID);
        $questions = Question::where('page_number', $page)
            ->orderBy('question_number')
            ->get();

        $rules = [];
        foreach ($questions as $q) {
            $rules["answers.{$q->id}"] = 'required|in:Yes,No';
        }
        $validated = $request->validate($rules, [
            'answers.*.required' => 'Please select Yes or No for every question on this page.',
        ]);

        foreach ($questions as $q) {
            $answer = $validated['answers'][$q->id];
            $itemScore = ($answer === $q->risk_answer) ? 1 : 0;

            ScreeningResponse::updateOrCreate(
                [
                    'screening_id' => $screening->id,
                    'question_id' => $q->id,
                ],
                [
                    'answer' => $answer,
                    'item_score' => $itemScore,
                ]
            );
        }

        if ($page < 4) {
            return redirect()->route('screening.page', [
                'screeningID' => $screening->id,
                'page' => $page + 1,
            ]);
        }

        $totalScore = ScreeningResponse::where('screening_id', $screening->id)->sum('item_score');

        if ($totalScore <= 2) {
            $riskLevel = 'Low Risk';
        } elseif ($totalScore <= 7) {
            $riskLevel = 'Medium Risk';
        } else {
            $riskLevel = 'High Risk';
        }

        $screening->update([
            'screening_status' => 'Completed',
            'total_score' => $totalScore,
            'risk_level' => $riskLevel,
            'screening_datetime' => now(),
        ]);

        $child = Child::find($screening->child_id);
        if ($child) {
            $child->update(['screening_status' => $riskLevel]);
        }

        Notification::create([
            'parent_id' => $screening->parent_id,
            'alert_id' => null,
            'screening_id' => $screening->id,
            'message' => "M-CHAT-R Screening Completed: Score {$totalScore}/20 ({$riskLevel}). Tap to view results and recommendations.",
            'created_datetime' => now(),
            'delivery_status' => 'Delivered',
            'is_read' => false,
        ]);

        return redirect()->route('screening.result', ['screeningID' => $screening->id]);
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

        $questions = Question::orderBy('page_number')
            ->orderBy('question_number')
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

        Question::create([
            'question_number' => $validated['questionNumber'],
            'page_number'     => $validated['pageNumber'],
            'question_text'   => $validated['questionText'],
            'risk_answer'     => $validated['riskAnswer'],
        ]);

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

        $question->update([
            'question_number' => $validated['questionNumber'],
            'page_number'     => $validated['pageNumber'],
            'question_text'   => $validated['questionText'],
            'risk_answer'     => $validated['riskAnswer'],
        ]);

        return redirect()->route('screening.questions.index')
            ->with('success', "Question #{$question->question_number} updated successfully.");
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