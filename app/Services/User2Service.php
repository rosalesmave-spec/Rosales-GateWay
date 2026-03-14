<?php
namespace App\Services;

use App\Traits\ConsumesExternalService;

class User2Service
{
    use ConsumesExternalService;

    /**
     * The base uri to consume the User2 Service
     * @var string
     */
    public $baseUri;

    /**
     * Create a new controller instance
     * @return void
     */
    public function __construct()
    {
        $this->baseUri = config('services.users2.base_uri');
    }

    /**
     * Obtain the full list of Users from User2 Site
     * @return string
     */
    public function obtainUsers2()
    {
        return $this->performRequest('GET', '/api/users');  // Added /api prefix
    }

    /**
     * Create one user using the User2 service
     * @return string
     */
    public function createUser2($data)
    {
        return $this->performRequest('POST', '/api/users', $data);  // Added /api prefix
    }

    /**
     * Obtain one single user from the User2 service
     * @return string
     */
    public function obtainUser2($id)
    {
        return $this->performRequest('GET', "/api/users/{$id}");  // Added /api prefix
    }

    /**
     * Update an instance of user2 using the User2 service
     * @return string
     */
    public function editUser2($data, $id)
    {
        return $this->performRequest('PUT', "/api/users/{$id}", $data);  // Added /api prefix
    }

    /**
     * Remove an existing user
     * @return Illuminate\Http\Response
     */
    public function deleteUser2($id)
    {
        return $this->performRequest('DELETE', "/api/users/{$id}");  // Added /api prefix
    }
}