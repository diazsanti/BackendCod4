<?php 

namespace App\Controllers\User;

use App\Dto\Request\User\UserRequest;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use App\Services\User\UserCreatorService;

class UserPostController extends ResourceController {

    private UserCreatorService $userCreatorService;

    public function __construct() {
        $this->userCreatorService = new UserCreatorService();
    }

    public function create(): ResponseInterface 
    {
        $parameters = $this->request->getJson();

        $rules = [
            'username'  => 'required|min_length[3]',
            'password'  => 'required|min_length[6]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'dni'       => 'required|is_unique[users.dni]',
            'profileId' => 'required'
        ];

        $messages = [
            'email' => [
                'required'    => 'El correo electrónico es obligatorio.',
                'valid_email' => 'Ingresa un formato de correo válido.',
                'is_unique'   => 'Este correo electrónico ya existe en la base de datos.'
            ],
            'dni' => [
                'required'  => 'El DNI es obligatorio.',
                'is_unique' => 'Este número de DNI ya está asignado a otro usuario.'
            ]
        ];

        if (!$this->validateData((array)$parameters, $rules, $messages)) {
            return $this->respond([
                'status'   => false,
                'error'    => 'Error de validación',
                'messages' => $this->validator->getErrors()
            ], 400); 
        }

        $userRequest = $this->getRequest();
        $userResponse = $this->userCreatorService->create($userRequest);

        return $this->response->setJSON($userResponse);   
    }

    private function getRequest(): UserRequest
    {
        $parameters = $this->request->getJson();

        return new UserRequest(
            $parameters->username,
            $parameters->email,
            $parameters->password,
            $parameters->dni ?? null,
            $parameters->profileId
        );
    }
}