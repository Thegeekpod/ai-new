<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GitController extends Controller
{
    public function __construct(private GitService $git)
    {
    }

    public function index(): View
    {
        $status = $this->git->status();

        return view('admin.git.index', compact('status'));
    }

    public function push(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'commit_message' => ['required', 'string', 'max:200'],
            'action' => ['nullable', 'in:commit_push,commit_only'],
        ]);

        $push = ($validated['action'] ?? 'commit_push') === 'commit_push';
        $result = $this->git->commitAndPush($validated['commit_message'], $push);

        if (! $result['ok']) {
            return redirect()
                ->route('admin.git.index')
                ->with('error', $result['message'])
                ->with('git_output', $result['output']);
        }

        return redirect()
            ->route('admin.git.index')
            ->with('status', $result['message'])
            ->with('git_output', $result['output']);
    }

    public function pull(): RedirectResponse
    {
        $result = $this->git->pull();

        if (! $result['ok']) {
            return redirect()
                ->route('admin.git.index')
                ->with('error', $result['message'])
                ->with('git_output', $result['output']);
        }

        return redirect()
            ->route('admin.git.index')
            ->with('status', $result['message'])
            ->with('git_output', $result['output']);
    }
}
