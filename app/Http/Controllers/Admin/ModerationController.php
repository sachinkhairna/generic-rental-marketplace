<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ModerationService;
use Illuminate\Http\Request;

class ModerationController extends Controller
{
    protected $moderationService;

    public function __construct(ModerationService $moderationService)
    {
        $this->moderationService = $moderationService;
    }

    public function index()
    {
        $stats = $this->moderationService->getStats();
        $reports = $this->moderationService->getReports(10);
        return view('admin.moderation.index', compact('stats', 'reports'));
    }

    public function show($id)
    {
        $report = $this->moderationService->findById($id);
        return view('admin.moderation.show', compact('report'));
    }

    public function resolve(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:none,warning,content_removed,user_suspended,user_banned',
        ]);

        $success = $this->moderationService->resolveReport(
            $id,
            $request->action,
            auth()->id()
        );

        if ($success) {
            return redirect()->route('admin.moderation.index')
                ->with('success', 'Report resolved and action taken successfully.');
        }

        return back()->with('error', 'Failed to resolve report.');
    }

    public function dismiss($id)
    {
        // Mark as dismissed without taking action against the user
        $this->moderationService->resolveReport($id, 'none', auth()->id());

        // Force update status to dismissed specifically
        \App\Models\Report::where('id', $id)->update(['status' => 'dismissed']);

        return redirect()->route('admin.moderation.index')
            ->with('success', 'Report dismissed.');
    }
}
