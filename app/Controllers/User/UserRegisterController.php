<?php 

namespace App\Controllers\User;

use App\Dto\Request\User\UserRequest;
use App\Services\User\UserCreatorService;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

final class UserRegisterController extends ResourceController {

    private UserCreatorService $userCreatorService;

    public function __construct() {
        $this->userCreatorService = new UserCreatorService();
    }

    public function register(): ResponseInterface 
    {
        $parameters = $this->request->getJson();

        $rules = [
            'username' => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
            'email'    => 'required|valid_email|is_unique[users.email]', 
            'dni'      => 'required|is_unique[users.dni]'               
        ];

        $messages = [
            'email' => [
                'required'    => 'El correo electrónico es obligatorio.',
                'valid_email' => 'Por favor, ingresa un formato de correo válido.',
                'is_unique'   => 'Este correo electrónico ya se encuentra registrado.'
            ],
            'dni' => [
                'required'  => 'El DNI es obligatorio.',
                'is_unique' => 'Este DNI ya pertenece a un usuario registrado.'
            ]
        ];

        if (!$this->validateData((array)$parameters, $rules, $messages)) {
            return $this->respond([
                'status'   => false,
                'error'    => 'Error de validación',
                'messages' => $this->validator->getErrors() 
            ], 400); // 
        }

        $userRequest = $this->getRequest();
        $userResponse = $this->userCreatorService->create($userRequest);

        return $this->response->setJSON([
            'status' => true,
            'message' => '¡Te registraste correctamente!',
            'data' => $userResponse
        ]);   
    }

    private function getRequest(): UserRequest
    {
        $parameters = $this->request->getJson();
        $defaultProfileId = 2; 

        $dni = 0;
        if (!empty($parameters->dni) && is_numeric($parameters->dni)) {
            $dni = (int)$parameters->dni;
        }

        return new UserRequest(
            $parameters->username,
            $parameters->email,
            $parameters->password,
            $dni,
            $defaultProfileId
        );
    }
}