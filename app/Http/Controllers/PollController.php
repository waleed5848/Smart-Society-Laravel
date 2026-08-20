<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    
    public function index()
    {
        $polls = Poll::with(['options', 'votes'])->latest()->get();
        return view('admin.polls.index', compact('polls'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'options'  => 'required|array|min:2',
            'options.*' => 'required|string|max:150',
        ]);

        return DB::transaction(function () use ($request) {
            $poll = Poll::create([
                'question'   => $request->question,
                'is_active'  => true,
                'created_by' => auth()->id(),
            ]);

            foreach ($request->options as $optionText) {
                if (!empty(trim($optionText))) {
                    PollOption::create([
                        'poll_id'     => $poll->id,
                        'option_text' => trim($optionText),
                        'votes_count' => 0,
                    ]);
                }
            }

            return back()->with('success', 'Digital Poll created successfully!');
        });
    }

    
    public function vote(Request $request)
    {
        $request->validate([
            'poll_id'        => 'required|exists:polls,id',
            'poll_option_id' => 'required|exists:poll_options,id',
        ]);

        $userId = auth()->id();
        $pollId = $request->poll_id;
        $optionId = $request->poll_option_id;

        $poll = Poll::findOrFail($pollId);
        if (!$poll->is_active) {
            return back()->withErrors(['poll' => 'This poll has ended and is no longer accepting votes.']);
        }

        $alreadyVoted = Vote::where('poll_id', $pollId)->where('user_id', $userId)->exists();
        if ($alreadyVoted) {
            return back()->withErrors(['poll' => 'You have already submitted your vote for this poll.']);
        }

        DB::transaction(function () use ($pollId, $optionId, $userId) {
            Vote::create([
                'poll_id'        => $pollId,
                'poll_option_id' => $optionId,
                'user_id'        => $userId,
            ]);

            PollOption::where('id', $optionId)->increment('votes_count');
        });

        return back()->with('success', 'Your vote has been cast successfully!');
    }

   
    public function destroy($id)
    {
        $poll = Poll::findOrFail($id);
        $poll->delete();

        return back()->with('success', 'Poll deleted successfully!');
    }
}
