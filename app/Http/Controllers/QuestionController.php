<?php
namespace App\Http\Controllers;
use App\Models\Question;
use Illuminate\Http\Request;
class QuestionController extends Controller {
    public function index(Request $r) {
        return Question::when($r->category_id, fn($q) => $q->where('category_id', $r->category_id))->get();
    }
    public function store(Request $r) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $d = $r->validate(['category_id'=>'required|exists:categories,id','question'=>'required|string','options'=>'required|array|min:2','correct_answer'=>'required|integer','explanation'=>'nullable|string']);
        return Question::create($d);
    }
    public function update(Request $r, Question $question) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $question->update($r->validate(['category_id'=>'sometimes|exists:categories,id','question'=>'sometimes|string','options'=>'sometimes|array','correct_answer'=>'sometimes|integer','explanation'=>'nullable|string']));
        return $question;
    }
    public function destroy(Request $r, Question $question) {
        if ($r->user()->role !== 'admin') return response()->json(['message'=>'Forbidden'], 403);
        $question->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
