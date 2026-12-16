<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CampaignRequest;
use App\Services\CampaignService;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    protected $campaignService;

    public function __construct(CampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    public function index()
    {
        $campaigns = $this->campaignService->getAll();
        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.campaigns.create');
    }

    public function store(CampaignRequest $request)
    {
        $validated = $request->validated();

        // 👇 Handle Image Upload
        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $request->file('banner_image')->store('campaigns', 'public');
        }

        $this->campaignService->create($validated);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign created successfully.');
    }

    public function edit($id)
    {
        $campaign = $this->campaignService->findById($id);
        return view('admin.campaigns.edit', compact('campaign'));
    }

    public function update(CampaignRequest $request, $id)
{
    $validated = $request->validated();
    $campaign = $this->campaignService->findById($id);

    // Handle image removal
    if ($request->input('remove_banner') === '1') {
        if ($campaign->banner_image) {
            Storage::disk('public')->delete($campaign->banner_image);
            $validated['banner_image'] = null;
        }
    }

    // Handle new image upload
    if ($request->hasFile('banner_image')) {
        // Delete old image if exists
        if ($campaign->banner_image) {
            Storage::disk('public')->delete($campaign->banner_image);
        }
        $validated['banner_image'] = $request->file('banner_image')->store('campaigns', 'public');
    }

    $this->campaignService->update($id, $validated);

    return redirect()->route('admin.campaigns.index')
        ->with('success', 'Campaign updated successfully.');
}

    public function destroy($id)
    {
        $campaign = $this->campaignService->findById($id);

        // 👇 Delete associated image when deleting campaign
        if ($campaign->banner_image) {
            Storage::disk('public')->delete($campaign->banner_image);
        }

        $this->campaignService->delete($id);

        return redirect()->route('admin.campaigns.index')
            ->with('success', 'Campaign deleted successfully.');
    }
}
