<?php

namespace App\Jobs;

use App\Constants\AppConstants;
use App\Http\Response\ApiResponse;
use App\Models\ProductDraft;
use App\Models\ProductPublished;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class PublishProductJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $draftId;
    protected $created_by_id;

    public int $tries = 3;
    public int $backoff = 10;

    public function __construct($draftId, $created_by_id)
    {
        $this->draftId = $draftId;
        $this->created_by_id = $created_by_id;
    }

    public function handle(): void
    {
        try {
            
        $draft = ProductDraft::find($this->draftId);
 
        if (!$draft) {
            Log::warning("Draft not found for ID: " . $this->draftId);
            return;
        }

       $requiredFields = [
                AppConstants::PRODUCT_NAME,
                AppConstants::WS_CODE,
                AppConstants::CATEGORY_ID,
                AppConstants::CATEGORY_NAME,
                AppConstants::ACTIVE,
                AppConstants::COMBINATION,
                AppConstants::ASSURED,
                AppConstants::CREATED_BY_ID,
                AppConstants::DISCONTINUTED,
                AppConstants::LIVE,
            ];

            foreach ($requiredFields as $field) {
                if (empty($draft->{$field})) {
                    Log::error("Missing or null field '{$field}' in draft ID: {$this->draftId}");
                    throw new Exception("Draft has missing required field: {$field}");
                }
            }

           
            ProductPublished::create([
                AppConstants::PRODUCT_NAME     => $draft->product_name,
                AppConstants::WS_CODE          => $draft->ws_code,
                AppConstants::CATEGORY_ID      => $draft->category_id,
                AppConstants::DRAFT_ID         => $this->draftId,
                AppConstants::COMBINATION      => $draft->combination,
                AppConstants::ASSURED          => $draft->is_assured,
                AppConstants::LIVE             => $draft->is_live,
                AppConstants::DISCONTINUTED    => $draft->is_discontinued,
                AppConstants::ACTIVE           => $draft->is_active,
                AppConstants::CREATED_BY_ID    => $this->created_by_id,
            ]);

            Log::info("Published product created for draft ID: " . $this->draftId);
        
        } catch (Exception $e) {
            throw $e;
        }
        
    }

    public function failed(Exception $exception): void
    {
        Log::error("❌ PublishProductJob FAILED for draft ID: {$this->draftId}. Reason: {$exception->getMessage()}");

    }


}
