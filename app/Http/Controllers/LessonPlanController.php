<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LessonPlan;

class LessonPlanController extends Controller
{
    public function index()
    {
        $plans = LessonPlan::where('user_id', auth()->id())
                    ->latest()
                    ->paginate(7);

        return view('teacher.lessons.index', compact('plans'));
    }

    public function create()
    {
        return view('teacher.lessons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'pdf' => 'nullable|mimes:pdf|max:2048'
        ]);

        $path = null;

        if ($request->hasFile('pdf')) {
            $path = $request->file('pdf')->store('lesson_pdfs', 'public');
        }

        LessonPlan::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'subject' => $request->subject,
            'class' => $request->class,
            'pdf_path' => $path,
        ]);

        return redirect()->route('teacher.lessons')->with('success', 'Lesson created');
    }

    public function edit($id)
    {
        $plan = LessonPlan::findOrFail($id);
        return view('teacher.lessons.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $plan = LessonPlan::findOrFail($id);

        if ($request->hasFile('pdf')) {
            $path = $request->file('pdf')->store('lesson_pdfs', 'public');
            $plan->pdf_path = $path;
        }

        $plan->update([
            'title' => $request->title,
            'subject' => $request->subject,
            'class' => $request->class,
        ]);

        return redirect()->route('teacher.lessons')->with('success', 'Updated');
    }

    public function destroy($id)
    {
        $plan = LessonPlan::findOrFail($id);
        $plan->delete();

        return back()->with('success', 'Deleted');
    }

    public function review()
    {
    $plans = LessonPlan::with('user')
    ->latest()
    ->paginate(10);

    return view('head.lessons.index', compact('plans'));
    }

    public function approve($id)
    {
    $plan = LessonPlan::findOrFail($id);

    $plan->status = 'approved';
    $plan->save();

    return back()->with('success', 'Lesson approved');
    }

    public function reject($id)
    {
    $plan = LessonPlan::findOrFail($id);

    $plan->status = 'rejected';
    $plan->save();

    return back()->with('success', 'Lesson rejected');
    }
    public function feedback(Request $request, $id)
    {
    $request->validate([
        'feedback'=>'required'
    ]);

    $plan = LessonPlan::findOrFail($id);

    $plan->update([
        'feedback'=>$request->feedback
    ]);

    return back()->with('success','Feedback submitted');
    }

    public function rate(Request $request, $id)
    {
    $request->validate([
        'rating' => 'required|integer|min:1|max:5'
    ]);

    $plan = LessonPlan::findOrFail($id);

    $plan->update([
        'rating' => $request->rating
    ]);

    return back()->with('success','Rating submitted');
    }



}
