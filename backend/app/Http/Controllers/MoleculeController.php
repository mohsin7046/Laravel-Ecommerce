<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\ApiResource;
use App\Http\Response\ApiResponse;
use App\Http\Services\SearchService;
use App\Models\Molecule;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MoleculeController extends Controller
{
    protected $molecule;
    protected $searchService;

    public function __construct(Molecule $molecule)
    {
        $this->molecule = $molecule;
        $this->searchService = new SearchService('Molecule');
    }

    public function index()
    {
        try {
            $molecules = $this->molecule->whereNull('deleted_at')->get();

            $data = ApiResource::make($molecules[0]);

            return ApiResponse::successResponse("Molecule list fetched successfully", $data);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e, 500);
        }
    }

   
    public function store(UserRequest $request)
    {
        try {

            $requestData = $request->all();
            $requestData['created_by_id'] = auth()->id();

            $molecule = $this->molecule->create($requestData);

            $data = new ApiResource($molecule);

            return ApiResponse::successResponse("successfully created molecule", $data, 201);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e, 500);
        }
    }

    public function show(string $id)
    {
        try {
            $molecule = $this->molecule->where('id', $id)->whereNull('deleted_at')->firstOrFail();

            $data = new ApiResource($molecule);

            return ApiResponse::successResponse("Molecule details fetched successfully", $data);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e, 500);
        }
    }



    public function update(UserRequest $request, string $id)
    {
        try {
            info("controller");
            $molecule = $this->molecule->where('id', $id)->whereNull('deleted_at')->firstOrFail();

            $updateData = $request->only(['molecule_name', 'is_active']);
            $updateData['updated_by_id'] = auth()->id();

            $molecule->update($updateData);

            $data = new ApiResource($molecule->fresh());

            return ApiResponse::successResponse("Molecule updated successfully", $data);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e, 500);
        } catch (QueryException $e) {
            return ApiResponse::errorResponse($e, 500);
        }
    }


    public function destroy(string $id)
    {
        try {
            $molecule = $this->molecule->where('id', $id)->whereNull('deleted_at')->firstOrFail();

            $molecule->update([
                'deleted_at' => now(),
                'updated_by_id' => auth()->id()
            ]);

            return ApiResponse::successResponse("Molecule deleted successfully", null, 204);
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e, 500);
        }
    }

     public function searchMolecule(Request $request)
    {
        try {

            $searchTerm = $request->input('q', '');
            $filters = [];
            if ($request->has('is_active')) {
                $filters['is_active'] = $request->input('is_active');
            }

            $results = $this->searchService->search($searchTerm, $filters);

           return ApiResponse::successResponse('Fetch sucessfully',$results,200);
           
        } catch (Exception $e) {
            return ApiResponse::errorResponse($e,500);
        }
    }


}
