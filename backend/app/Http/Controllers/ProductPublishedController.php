<?php

namespace App\Http\Controllers;

use App\Jobs\PublishProductJob;
use Illuminate\Http\Request;

class ProductPublishedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        $request->validate([
            'draft_id' => 'required|exists:product_drafts,id',
        ]);

        $draftId = $request->draft_id;

        PublishProductJob::dispatch(draftId: $draftId, created_by_id: 1);

        info("Publish job queued for draft ID: $draftId");

        return response()->json([
            'message' => 'Product publish job queued successfully',
            'draft_id' => $draftId,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
