<?php

namespace App\Http\Controllers;

use App\Constants\AppConstants;
use App\Http\Requests\MoleculeRequest;
use App\Http\Resources\ApiResource;
use App\Http\Services\MoleculeService;
use App\Http\Services\SearchService;
use App\Models\Molecule;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MoleculeController extends Controller
{
    protected $molecule;
  
    public function __construct(MoleculeService $molecule)
    {
        $this->molecule = $molecule;

        parent::__construct(app('App\Constants\AppConstants'));
    }   

    public function index(Request $request){
         try {
             $data = $this->molecule->getAllMoleculewithSerachFilter($request);

             return $this->successResponse(
                AppConstants::MOLECULE_FETCH_SUCCESS,
                $data,
                AppConstants::HTTP_CREATED
            );
         }  catch (Exception $e) {
            return $this->errorResponse($e, AppConstants::HTTP_INTERNAL_SERVER_ERROR);
        }
       
    }

    public function store(MoleculeRequest $request)
    {
        try { 
            $requestData = $request->validated();

            $requestData[AppConstants::CREATED_BY_ID] = auth()->id();

            $data = $this->molecule->createMolecule($requestData);

            return $this->successResponse(
                AppConstants::MOLECULE_CREATE_SUCCESS,
                $data,
                AppConstants::HTTP_CREATED
            );

        } catch (Exception $e) {
            return $this->errorResponse($e, AppConstants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(MoleculeRequest $request)
    {
        try {

            $id = $request->validated()['id'];
            
            $data = $this->molecule->getMoleculeById($id);

            return $this->successResponse(
                AppConstants::MOLECULE_FETCH_SUCCESS,
                $data,
                AppConstants::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->errorResponse($e, AppConstants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


   public function update(MoleculeRequest $request)
    {
        try {
            $id = $request->validated()['id'];
            $requestData = $request->validated();

            $updateData = [
                AppConstants::MOLECULE_NAME=>$requestData[AppConstants::MOLECULE_NAME],
                AppConstants::ACTIVE=>$requestData[AppConstants::ACTIVE],
            ];

            $updateData[AppConstants::UPDATED_BY_ID] = auth()->id();

            $data = $this->molecule->updateMolecule($id, $updateData);

            return $this->successResponse(
                AppConstants::MOLECULE_UPDATE_SUCCESS,
                $data,
                AppConstants::HTTP_OK
            );
        } catch (QueryException|Exception $e) {
            return $this->errorResponse($e, AppConstants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


   public function destroy(Molecule $request,string $id)
    {
        try {
            $this->molecule->deleteMolecule($id);

            return $this->successResponse(
                AppConstants::MOLECULE_DELETE_SUCCESS,
                null,
                AppConstants::HTTP_OK
            );
        } catch (Exception $e) {
            return $this->errorResponse($e, AppConstants::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    //  public function searchMolecule(Request $request)
    // {
    //     try {

    //         $searchTerm = $request->input('q', '');
    //         $filters = [];
    //         if ($request->has('is_active')) {
    //             $filters['is_active'] = $request->input('is_active');
    //         }

    //         $results = $this->searchService->search($searchTerm, $filters);

    //        return ApiResponse::successResponse('Fetch sucessfully',$results,200);
           
    //     } catch (Exception $e) {
    //         return ApiResponse::errorResponse($e,500);
    //     }
    // }


}
