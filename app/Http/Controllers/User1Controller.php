<?php
namespace App\Http\Controllers;

use App\Traits\ApiResponder;
use App\Services\User1Service;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class User1Controller extends Controller
{
    use ApiResponder;

    /**
     * The service to consume the User1 Microservice
     * @var User1Service
     */
    public $user1Service;

    /**
     * Create a new controller instance
     * @return void
     */
    public function __construct(User1Service $user1Service)
    {
        $this->user1Service = $user1Service;
    }

    /**
     * Return the list of users from Site1
     * @return Illuminate\Http\Response
     */
    public function index()
    {
        return $this->successResponse($this->user1Service->obtainUsers1());
    }

    /**
     * Create a new user in Site1
     * @return Illuminate\Http\Response
     */
    public function add(Request $request)
    {
        return $this->successResponse($this->user1Service->createUser1($request->all()), Response::HTTP_CREATED);
    }

    /**
     * Obtain and show one user from Site1
     * @return Illuminate\Http\Response
     */
    public function show($id)
    {
        return $this->successResponse($this->user1Service->obtainUser1($id));
    }

    /**
     * Update an existing user in Site1
     * @return Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        return $this->successResponse($this->user1Service->editUser1($request->all(), $id));
    }

    /**
     * Remove an existing user from Site1
     * @return Illuminate\Http\Response
     */
    public function delete($id)
    {
        return $this->successResponse($this->user1Service->deleteUser1($id));
    }
}